<?php

namespace App\Services\Diagnoses;

use App\Enums\ConsentKind;
use App\Enums\DiagnosisCreator;
use App\Enums\DiagnosisLevel;
use App\Enums\DiagnosisRowKind;
use App\Enums\ExternalClientItemKind;
use App\Enums\InboxItemType;
use App\Enums\MainDiagnosisStage;
use App\Enums\MaterialStatus;
use App\Enums\ParticipantRole;
use App\Enums\ScoreResultState;
use App\Enums\ScoreState;
use App\Enums\TreeElement;
use App\Models\Area;
use App\Models\Consent;
use App\Models\Diagnosis;
use App\Models\DiagnosisClaim;
use App\Models\DiagnosisRow;
use App\Models\DiagnosisType;
use App\Models\EvidenceTrace;
use App\Models\ExternalClient;
use App\Models\ExternalClientAnswer;
use App\Models\MainDiagnosis;
use App\Models\Material;
use App\Models\MaterialValueScore;
use App\Models\OccasionExperience;
use App\Models\Process;
use App\Models\ProcessOccasion;
use App\Models\RawDetection;
use App\Models\Value;
use App\Services\Capabilities\CapabilityAssessmentService;
use App\Services\Inbox\InboxService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Recalculates a main diagnosis from its materials (13, 18): one Folyamat
 * level subdiagnosis per measured process, then the rows of the four blocks,
 * the ring, the step and the biggest gap. Runs until publishing; a row
 * written by hand keeps its value, only the automatic one is updated next to it.
 */
class DiagnosisCalculator
{
    /**
     * Quotes shown on a value row of a process diagnosis; the traces keep all.
     */
    private const ROW_QUOTES = 5;

    /**
     * The rows that lost a withdrawn peer's trace in this run (20 · 20.5).
     *
     * @var list<int>
     */
    private array $withdrawnRowIds = [];

    /**
     * Whether a peer withdrew since the last calculation: the reason in the log of what changes now (20 · 20.5).
     */
    private bool $consentWithdrawn = false;

    public function recalculate(MainDiagnosis $main): void
    {
        $main->loadMissing('diagnosis.organization', 'valueSetVersion');

        // Published diagnoses do not change (13 · 13.4, 21 · 21.3).
        if (in_array($main->stage, [MainDiagnosisStage::Published, MainDiagnosisStage::Closed], true) || $main->valueSetVersion === null) {
            return;
        }

        $snapshot = $main->valueSetVersion->snapshot;
        $materials = $this->materials($main);
        $scores = MaterialValueScore::query()
            ->whereIn('material_id', $materials->pluck('id'))
            ->whereNull('speaker')
            ->get()
            ->groupBy('material_id');
        $this->consentWithdrawn = $main->calculated_at !== null && Consent::query()
            ->where('main_diagnosis_id', $main->id)
            ->where('kind', ConsentKind::Answers)
            ->where('revoked_at', '>=', $main->calculated_at)
            ->exists();

        DB::transaction(function () use ($main, $snapshot, $materials, $scores): void {
            $dropped = $this->dropWithdrawnTraces($main);
            // A trace taken out of the report earlier does not count for the row (20 · 20.2).
            $this->withdrawnRowIds = $dropped->whereNull('excluded_at')->pluck('diagnosis_row_id')->unique()->values()->all();
            $processDiagnoses = $this->processDiagnoses($main, $snapshot, $materials, $scores);
            $this->mainRows($main, $snapshot, $materials, $scores, $processDiagnoses);
            $this->externalClientDiagnoses($main, $snapshot);
            $this->fallBackWithdrawnRows($main->diagnosis);
            $this->fallBackWithdrawnClaims($main, $dropped->pluck('id')->all());
            $this->summarize($main);
        });

        // The capabilities read the same materials, e.g. without a peer who withdrew (NM-12).
        app(CapabilityAssessmentService::class)->refresh($main->diagnosis);
    }

    /**
     * The materials of the diagnosis (18 · 18.4): occasions, unclassified and
     * "Egyéb" ones, mirrors and attached uploads, without those of peers who
     * withdrew their consent (25 · 25.6).
     *
     * @return Collection<int, Material>
     */
    public function materials(MainDiagnosis $main): Collection
    {
        return Material::query()
            ->where('parent_diagnosis_id', $main->diagnosis_id)
            ->where('status', MaterialStatus::Processed)
            ->where(fn ($query) => $query->whereNull('user_id')->orWhereNotIn('user_id', $this->withdrawnUserIds($main)))
            ->with('occasion')
            ->get();
    }

    /**
     * @return list<int>
     */
    public function withdrawnUserIds(MainDiagnosis $main): array
    {
        return $main->participants()
            ->where('role', ParticipantRole::Peer)
            ->whereNotNull('started_at')
            ->get()
            ->filter(fn ($participant) => ! Consent::query()
                ->where('user_id', $participant->user_id)
                ->where('main_diagnosis_id', $main->id)
                ->where('kind', ConsentKind::Answers)
                ->whereNull('revoked_at')
                ->exists())
            ->pluck('user_id')
            ->all();
    }

    /**
     * A peer who withdrew takes every trace of theirs from the reading, also
     * those added by hand from their material or chosen for an area or the
     * tree (18 · 18.6, 20 · 20.5). A trace written by hand without a material
     * has no owner and stays.
     *
     * @return Collection<int, EvidenceTrace> the traces taken out
     */
    private function dropWithdrawnTraces(MainDiagnosis $main): Collection
    {
        $withdrawn = $this->withdrawnUserIds($main);

        if ($withdrawn === []) {
            return collect();
        }

        $traces = EvidenceTrace::query()
            ->whereIn('diagnosis_row_id', $main->diagnosis->rows()->select('id'))
            ->where(fn ($query) => $query->whereIn('user_id', $withdrawn)
                ->orWhereIn('material_id', Material::query()->whereIn('user_id', $withdrawn)->select('id')))
            ->get(['id', 'diagnosis_row_id', 'excluded_at']);

        EvidenceTrace::query()->whereIn('id', $traces->pluck('id'))->delete();

        return $traces;
    }

    /**
     * A claim built on a withdrawn peer's trace waits for approval again and
     * becomes the admin's, so a new AI draft leaves it; one left without a
     * trace goes to the Beérkező, as after an account deletion (20 · 20.3, 20.5).
     *
     * @param  list<int>  $traceIds  the traces taken out
     */
    private function fallBackWithdrawnClaims(MainDiagnosis $main, array $traceIds): void
    {
        $claims = DiagnosisClaim::query()
            ->where('diagnosis_id', $main->diagnosis_id)
            ->get()
            ->filter(fn (DiagnosisClaim $claim) => array_intersect($claim->trace_ids ?? [], $traceIds) !== []);

        foreach ($claims as $claim) {
            if ($claim->isApproved()) {
                app(ReadingService::class)->log($main->diagnosis, $claim, 'fell_back_withdrawn', null);
            }

            $claim->update([
                'trace_ids' => array_values(array_diff($claim->trace_ids, $traceIds)),
                'status' => DiagnosisClaim::DRAFT,
                'ai_call_id' => $claim->isApproved() ? null : $claim->ai_call_id,
                'approved_at' => null,
                'approved_by' => null,
            ]);

            if ($claim->trace_ids === []) {
                app(InboxService::class)->open(
                    InboxItemType::ProcessingError,
                    __('admin.inbox.rows.claim_without_trace_withdrawn', ['claim' => mb_substr($claim->text, 0, 120)]),
                    diagnosis: $main->diagnosis,
                    subject: $claim,
                    dedupeKey: 'claim-without-trace:'.$claim->id,
                );
            }
        }
    }

    /**
     * An approved row that lost a withdrawn peer's trace waits again, also when
     * its value stays, it was written over or scored by hand (20 · 20.5). A row
     * whose calculated value changed already fell back in {@see writeRow()}.
     */
    private function fallBackWithdrawnRows(Diagnosis $diagnosis): void
    {
        $diagnosis->rows()
            ->whereIn('id', $this->withdrawnRowIds)
            ->whereNotNull('approved_at')
            ->get()
            ->each(function (DiagnosisRow $row) use ($diagnosis): void {
                app(ReadingService::class)->log($diagnosis, $row, 'fell_back_withdrawn', null);
                $row->forceFill(['approved_at' => null, 'approved_by' => null])->save();
            });
    }

    /**
     * @param  array<string, mixed>  $snapshot
     * @param  Collection<int, Material>  $materials
     * @param  Collection<int, Collection<int, MaterialValueScore>>  $scores
     * @return Collection<int, Diagnosis> process id => its Folyamat level diagnosis
     */
    private function processDiagnoses(MainDiagnosis $main, array $snapshot, Collection $materials, Collection $scores): Collection
    {
        $processes = $main->processes()->get();

        if ($processes->isEmpty()) {
            $processes = Process::query()->whereBelongsTo($main->diagnosis->organization)->measured()->get();
        }

        $diagnoses = $processes->mapWithKeys(fn (Process $process) => [
            $process->id => $this->processDiagnosis($main, $process, $snapshot, $materials, $scores),
        ]);

        // A process taken off the diagnosis takes its calculated diagnosis with it (13 · 13.1).
        Diagnosis::query()
            ->where('parent_id', $main->diagnosis_id)
            ->where('level', DiagnosisLevel::Process)
            ->where('creator_kind', DiagnosisCreator::Automatic)
            ->whereNotIn('id', $diagnoses->pluck('id'))
            ->get()
            ->each(fn (Diagnosis $orphan) => $orphan->delete());

        return $diagnoses;
    }

    /**
     * One Folyamat level diagnosis (13): rows from the occasions' scores, the
     * process point, the experience and the effectiveness.
     *
     * @param  array<string, mixed>  $snapshot
     * @param  Collection<int, Material>  $materials
     * @param  Collection<int, Collection<int, MaterialValueScore>>  $scores
     */
    private function processDiagnosis(MainDiagnosis $main, Process $process, array $snapshot, Collection $materials, Collection $scores): Diagnosis
    {
        $processIds = [$process->id, ...$process->children()->pluck('id')->all()];
        $occasionMaterials = $materials
            ->filter(fn (Material $material) => $material->occasion !== null && in_array($material->occasion->process_id, $processIds, true))
            ->groupBy('process_occasion_id');
        $occasions = ProcessOccasion::query()->whereIn('id', $occasionMaterials->keys())->orderBy('occurred_at')->get();
        // The V11·c answers of this diagnosis, on the occasions it uses (12 · 12.4).
        $experiences = OccasionExperience::query()
            ->where('main_diagnosis_id', $main->id)
            ->whereIn('process_occasion_id', $occasions->pluck('id'))
            ->whereNotNull('submitted_at')
            ->whereNotIn('user_id', $this->withdrawnUserIds($main))
            ->get();
        $usedMaterials = $occasionMaterials->flatten(1);

        $minimum = $main->isSnapshot() ? 1 : 2;
        $diagnosis = $this->processDiagnosisRecord($main, $process, $occasions);
        $rowScores = [];
        $keep = [];

        foreach ($snapshot['values'] ?? [] as $position => $item) {
            // One point per occasion, however many materials it has (13 · 13.2).
            $perOccasion = $occasions->map(fn (ProcessOccasion $occasion) => ScoreMath::mean(
                $occasionMaterials->get($occasion->id, collect())
                    ->map(fn (Material $material) => $this->scoreOf($scores, $material, (int) $item['value_id']))
                    ->filter(fn ($score) => $score !== null)
                    ->values()
                    ->all(),
            ))->filter(fn ($score) => $score !== null)->values()->all();

            $mean = ScoreMath::mean($perOccasion);
            $deviation = ScoreMath::deviation($perOccasion);
            $experience = $this->experienceOf($experiences, 'value:'.$item['key'], $main);

            $row = $this->writeRow($diagnosis, ['kind' => DiagnosisRowKind::Value, 'value_id' => $item['value_id']], [
                'value_version_id' => $item['source_version_id'] ?? null,
                'position' => $position,
                'quotes' => $this->quotesFor($usedMaterials, $scores, (int) $item['value_id']),
            ], $mean, [
                'n' => count($perOccasion),
                // As on the aggregated rows (04 · 4.5): two decimals, with the warnings.
                'deviation' => $deviation === null ? null : round($deviation, 2),
                'warnings' => $this->occasionWarnings(count($perOccasion), $deviation),
                ...$experience['stats'],
            ], $experience['value']);
            $keep[] = $row->id;

            $this->tracesForValue($row, $usedMaterials, $scores, (int) $item['value_id'], $main);

            // The point is the mean of the rows; a row written by hand counts with its own value (13 · 13.3).
            if ($row->overridden_at !== null) {
                if ($row->score_state === ScoreState::Scored && $row->score !== null) {
                    $rowScores[] = (float) $row->score;
                }
            } elseif ($mean !== null) {
                $rowScores[] = $mean;
            }
        }

        $diagnosis->valueRows()->whereNotIn('id', $keep)->delete();

        $enough = $occasions->count() >= $minimum;
        $point = $enough ? ScoreMath::round1(ScoreMath::mean($rowScores)) : null;
        $pointState = match (true) {
            ! $enough => ScoreState::InsufficientData,
            $point === null => ScoreState::NoTrace,
            default => ScoreState::Scored,
        };

        // One verdict per occasion: what most of its people answered (13 · 13.3).
        $verdicts = $occasions->map(fn (ProcessOccasion $occasion) => ScoreMath::effectivenessVerdict(
            $experiences->where('process_occasion_id', $occasion->id)->pluck('effectiveness')->all(),
        ));
        $effectiveness = [
            ...collect(['yes', 'partial', 'no'])->mapWithKeys(fn (string $answer) => [$answer => $verdicts->filter(fn ($verdict) => $verdict === $answer)->count()])->all(),
            'none' => $verdicts->filter(fn ($verdict) => $verdict === null)->count(),
        ];

        $diagnosis->forceFill([
            'automatic_score' => $point,
            'automatic_score_state' => $pointState,
            ...($diagnosis->score_overridden_at === null ? ['score' => $point, 'score_state' => $pointState] : []),
            // The description is saved with the diagnosis, so it reads the same later (04 · 4.5, 13 · 13.5).
            'aggregation' => [
                'kind' => 'process',
                'process' => $process->name,
                'period' => $occasions->isEmpty() ? null : $diagnosis->dateLabel(),
                'occasions' => $occasions->count(),
                'minimum' => $minimum,
                'method' => __('admin.diagnoses.process_aggregation.rule', ['minimum' => $minimum]),
                'single_occasion' => $occasions->count() === 1 && $main->isSnapshot(),
                'effectiveness' => $effectiveness,
                'used' => $occasions->map(fn (ProcessOccasion $occasion) => [
                    'id' => $occasion->id,
                    'date' => $occasion->occurred_at->toDateString(),
                    'process_id' => $occasion->process_id,
                    'materials' => $occasionMaterials->get($occasion->id)->count(),
                ])->all(),
                'skipped' => $this->skippedOccasions($main, $processIds, $occasions->pluck('id')->all()),
                // Kept by DiagnosisService, also after going back to the automatic value.
                'overrides' => $diagnosis->aggregation['overrides'] ?? [],
                'calculated_at' => now()->toIso8601String(),
            ],
        ])->save();

        return $diagnosis;
    }

    /**
     * The score of one value in one material; a value the AI scored twice counts once.
     *
     * @param  Collection<int, Collection<int, MaterialValueScore>>  $scores
     */
    private function scoreOf(Collection $scores, Material $material, int $valueId): ?float
    {
        $score = $scores->get($material->id, collect())
            ->first(fn (MaterialValueScore $score) => $score->value_id === $valueId && $score->state === ScoreResultState::Scored)
            ?->score;

        return $score === null ? null : (float) $score;
    }

    /**
     * "Kevés adat" under three occasions, "megosztott" over 1,5 spread (04 · 4.5).
     *
     * @return list<string>
     */
    private function occasionWarnings(int $count, ?float $deviation): array
    {
        return array_values(array_filter([
            $count > 0 && $count < DiagnosisAggregator::FEW_USERS ? 'few_occasions' : null,
            $deviation !== null && $deviation > DiagnosisAggregator::DIVIDED_DEVIATION ? 'divided' : null,
        ]));
    }

    /**
     * The quotes behind a value row of a process diagnosis (13 · 13.5), the latest first.
     *
     * @param  Collection<int, Material>  $materials
     * @param  Collection<int, Collection<int, MaterialValueScore>>  $scores
     * @return list<array{detection_id: int, quote: string}>
     */
    private function quotesFor(Collection $materials, Collection $scores, int $valueId): array
    {
        $ids = $materials
            ->sortByDesc(fn (Material $material) => $material->occasion?->occurred_at?->timestamp ?? 0)
            ->flatMap(fn (Material $material) => $scores->get($material->id, collect())
                ->first(fn (MaterialValueScore $score) => $score->value_id === $valueId && $score->state === ScoreResultState::Scored)
                ?->detection_ids ?? [])
            ->unique()
            ->values();
        $detections = RawDetection::query()->whereIn('id', $ids)->whereNull('excluded_at')->pluck('quote', 'id');

        return $ids
            ->filter(fn (int $id) => $detections->has($id))
            ->take(self::ROW_QUOTES)
            ->map(fn (int $id) => ['detection_id' => $id, 'quote' => $detections->get($id)])
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, ProcessOccasion>  $occasions
     */
    private function processDiagnosisRecord(MainDiagnosis $main, Process $process, Collection $occasions): Diagnosis
    {
        $parent = $main->diagnosis;
        $first = $occasions->first()?->occurred_at;
        $last = $occasions->last()?->occurred_at;
        $period = match (true) {
            $first === null => __('admin.diagnoses.process_no_occasions'),
            $first->isSameDay($last) => $first->format('Y.m.d.'),
            default => $first->format('Y.m.d.').' – '.$last->format('Y.m.d.'),
        };

        $attributes = [
            'name' => mb_substr($process->name.' · '.$period, 0, 255),
            // The first and the last processed occasion; before any, the start of the diagnosis.
            'diagnosed_on' => ($first ?? $main->starts_on ?? today())->toDateString(),
            'diagnosed_until' => $last !== null && ! $first->isSameDay($last) ? $last->toDateString() : null,
            'value_set_version_id' => $main->value_set_version_id,
        ];

        // A Folyamat diagnosis recorded by hand stays the admin's (13 · 13.1).
        $diagnosis = Diagnosis::query()
            ->where('parent_id', $parent->id)
            ->where('level', DiagnosisLevel::Process)
            ->where('process_id', $process->id)
            ->where('creator_kind', DiagnosisCreator::Automatic)
            ->first();

        if ($diagnosis !== null) {
            $diagnosis->update($attributes);

            return $diagnosis;
        }

        return app(DiagnosisService::class)->create([
            ...$attributes,
            'organization_id' => $parent->organization_id,
            'level' => DiagnosisLevel::Process,
            'process_id' => $process->id,
            'diagnosis_type_id' => DiagnosisType::byKey(DiagnosisType::PROCESS)->id,
            'parent_id' => $parent->id,
        ], DiagnosisCreator::Automatic, $parent->status);
    }

    /**
     * Ügyfélmérés (35 · 35.7): one automatic subdiagnosis per client of the
     * diagnosis, from its users' sent answers, apart from the team's rows. A
     * client taken off the diagnosis takes its subdiagnosis with it.
     *
     * @param  array<string, mixed>  $snapshot
     */
    private function externalClientDiagnoses(MainDiagnosis $main, array $snapshot): void
    {
        $answers = ExternalClientAnswer::query()
            ->where('main_diagnosis_id', $main->id)
            ->whereNotNull('submitted_at')
            ->whereHas('material', fn ($query) => $query->where('status', MaterialStatus::Processed))
            ->with('material.occasion')
            ->get();
        $scores = MaterialValueScore::query()
            ->whereIn('material_id', $answers->pluck('material_id'))
            ->whereNull('speaker')
            ->get()
            ->groupBy('material_id');
        $keep = [];

        foreach ($main->externalClients()->with('items')->get() as $client) {
            $keep[] = $this->externalClientDiagnosis($main, $client, $snapshot, $answers->where('external_client_id', $client->id), $scores)->id;
        }

        Diagnosis::query()
            ->where('parent_id', $main->diagnosis_id)
            ->where('diagnosis_type_id', DiagnosisType::byKey(DiagnosisType::EXTERNAL_CLIENT)->id)
            ->whereNotIn('id', $keep)
            ->get()
            ->each(fn (Diagnosis $orphan) => $orphan->delete());
    }

    /**
     * A client's rows: per value chosen, the mean of its answers' scores for
     * that value, or when the client is measured on any value, the same for
     * every value found in its answers; per process asked, the mean of the
     * value scores of the answers about it, as a process point (13 · 13.3).
     *
     * @param  array<string, mixed>  $snapshot
     * @param  Collection<int, ExternalClientAnswer>  $answers
     * @param  Collection<int, Collection<int, MaterialValueScore>>  $scores
     */
    private function externalClientDiagnosis(MainDiagnosis $main, ExternalClient $client, array $snapshot, Collection $answers, Collection $scores): Diagnosis
    {
        $diagnosis = $this->externalClientDiagnosisRecord($main, $client);
        $values = collect($snapshot['values'] ?? [])->keyBy('key');
        $materials = $answers->pluck('material')->values();
        $position = 0;
        $keep = [];
        $chosenIds = [];

        foreach ($client->items->where('kind', ExternalClientItemKind::Value) as $item) {
            $value = $values->get($item->value_key);

            if ($value === null) {
                continue;
            }

            $valueId = (int) $value['value_id'];
            $points = $materials->map(fn (Material $material) => $this->scoreOf($scores, $material, $valueId))->filter(fn ($score) => $score !== null)->values()->all();
            $row = $this->writeRow($diagnosis, ['kind' => DiagnosisRowKind::Value, 'value_id' => $valueId], [
                'value_version_id' => $value['source_version_id'] ?? null,
                'position' => $position++,
                'quotes' => $this->quotesFor($materials, $scores, $valueId),
            ], ScoreMath::mean($points), ['n' => count($points), 'answers' => $materials->count()], null);
            $keep[] = $row->id;

            $this->tracesForValue($row, $materials, $scores, $valueId, $main);
            $chosenIds[] = $valueId;
        }

        // Measured on any value: every value found in the answers, by name (35 · 35.3).
        $foundIds = $client->measuresAnyValue()
            ? $materials->flatMap(fn (Material $material) => $scores->get($material->id, collect())->where('state', ScoreResultState::Scored)->pluck('value_id'))->unique()->diff($chosenIds)->values()->all()
            : [];

        foreach (Value::query()->whereIn('id', $foundIds)->with('latestVersion')->get()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE) as $value) {
            $points = $materials->map(fn (Material $material) => $this->scoreOf($scores, $material, $value->id))->filter(fn ($score) => $score !== null)->values()->all();
            $row = $this->writeRow($diagnosis, ['kind' => DiagnosisRowKind::Value, 'value_id' => $value->id], [
                'value_version_id' => $value->latestVersion?->id,
                'position' => $position++,
                'quotes' => $this->quotesFor($materials, $scores, $value->id),
            ], ScoreMath::mean($points), ['n' => count($points), 'answers' => $materials->count(), 'found' => true], null);
            $keep[] = $row->id;

            $this->tracesForValue($row, $materials, $scores, $value->id, $main);
        }

        foreach ($client->items->where('kind', ExternalClientItemKind::Process) as $item) {
            $processMaterials = $answers->where('process_id', $item->process_id)->pluck('material')->values();
            $points = $processMaterials->map(fn (Material $material) => ScoreMath::mean(
                $scores->get($material->id, collect())
                    ->where('state', ScoreResultState::Scored)
                    ->pluck('score')
                    ->map(fn ($score) => (float) $score)
                    ->all(),
            ))->filter(fn ($score) => $score !== null)->values()->all();
            $row = $this->writeRow($diagnosis, ['kind' => DiagnosisRowKind::Process, 'process_id' => $item->process_id], [
                'position' => $position++,
            ], ScoreMath::mean($points), ['n' => count($points), 'answers' => $processMaterials->count()], null);
            $keep[] = $row->id;

            $this->syncTraces($row, $processMaterials->flatMap(fn (Material $material) => $scores->get($material->id, collect())
                ->where('state', ScoreResultState::Scored)
                ->flatMap(fn (MaterialValueScore $score) => collect($score->detection_ids)->map(fn (int $id) => ['detection' => $id, 'material' => $material]))), $main);
        }

        // Only what the client is asked: no brand base block, no row of an item taken out.
        $diagnosis->rows()->whereNotIn('id', $keep)->delete();

        return $diagnosis;
    }

    private function externalClientDiagnosisRecord(MainDiagnosis $main, ExternalClient $client): Diagnosis
    {
        $parent = $main->diagnosis;
        $attributes = [
            'name' => mb_substr(__('external_clients.diagnosis_name', ['client' => $client->name]), 0, 255),
            'diagnosed_on' => ($main->running_at ?? $main->starts_on ?? today())->toDateString(),
            'value_set_version_id' => $main->value_set_version_id,
        ];

        $diagnosis = Diagnosis::query()
            ->where('parent_id', $parent->id)
            ->where('external_client_id', $client->id)
            ->where('creator_kind', DiagnosisCreator::Automatic)
            ->first();

        if ($diagnosis !== null) {
            $diagnosis->update($attributes);

            return $diagnosis;
        }

        return app(DiagnosisService::class)->create([
            ...$attributes,
            'organization_id' => $parent->organization_id,
            'level' => DiagnosisLevel::Organization,
            'external_client_id' => $client->id,
            'diagnosis_type_id' => DiagnosisType::byKey(DiagnosisType::EXTERNAL_CLIENT)->id,
            'parent_id' => $parent->id,
        ], DiagnosisCreator::Automatic, $parent->status);
    }

    /**
     * The occasions of the run that were not used, once each, and why (13 · 13.5):
     * a failed or unfinished material, only a withdrawn peer's material, or none.
     *
     * @param  list<int>  $processIds
     * @param  list<int>  $usedIds
     * @return list<array{id: int, date: string, process_id: int, reason: string}>
     */
    private function skippedOccasions(MainDiagnosis $main, array $processIds, array $usedIds): array
    {
        $start = ($main->starts_on ?? $main->running_at ?? $main->created_at)->copy()->startOfDay();
        $end = $main->publishes_on !== null ? min(now(), $main->publishes_on->copy()->endOfDay()) : now();

        return ProcessOccasion::query()
            ->whereIn('process_id', $processIds)
            ->whereNotIn('id', $usedIds)
            ->whereBetween('occurred_at', [$start, $end])
            ->with(['materials' => fn ($query) => $query->where('parent_diagnosis_id', $main->diagnosis_id)])
            ->orderBy('occurred_at')
            ->get()
            ->map(fn (ProcessOccasion $occasion) => [
                'id' => $occasion->id,
                'date' => $occasion->occurred_at->toDateString(),
                'process_id' => $occasion->process_id,
                'reason' => match (true) {
                    $occasion->materials->contains('status', MaterialStatus::Failed) => 'failed',
                    $occasion->materials->contains(fn (Material $material) => $material->status !== MaterialStatus::Processed) => 'processing',
                    $occasion->materials->isNotEmpty() => 'withdrawn',
                    default => 'no_material',
                },
            ])
            ->values()
            ->all();
    }

    /**
     * The four blocks of the main diagnosis (18 · 18.1).
     *
     * @param  array<string, mixed>  $snapshot
     * @param  Collection<int, Material>  $materials
     * @param  Collection<int, Collection<int, MaterialValueScore>>  $scores
     * @param  Collection<int, Diagnosis>  $processDiagnoses
     */
    private function mainRows(MainDiagnosis $main, array $snapshot, Collection $materials, Collection $scores, Collection $processDiagnoses): void
    {
        $diagnosis = $main->diagnosis;
        $experienceDiagnoses = $this->experienceDiagnoses($main);
        $situationExperiences = $this->situationExperiences($main);
        $position = 0;
        $keep = [];

        // Értékek: the mean of the materials' scores (18 · 18.4).
        foreach ($snapshot['values'] ?? [] as $item) {
            $perMaterial = $materials
                ->map(fn (Material $material) => $this->scoreOf($scores, $material, (int) $item['value_id']))
                ->filter(fn ($score) => $score !== null)
                ->values()
                ->all();
            $experience = $this->teamExperience($main, $experienceDiagnoses, fn (Diagnosis $experienceDiagnosis) => $experienceDiagnosis->valueRows->firstWhere('value_id', $item['value_id']));
            $situations = ScoreMath::mean(ScoreMath::numericAnswers($situationExperiences->map(fn (OccasionExperience $answer) => $answer->answers['value:'.$item['key']] ?? null)));

            $row = $this->writeRow($diagnosis, ['kind' => DiagnosisRowKind::Value, 'value_id' => $item['value_id']], [
                'value_version_id' => $item['source_version_id'] ?? null,
                'position' => $position++,
            ], ScoreMath::mean($perMaterial), [
                'n' => count($perMaterial),
                'deviation' => ScoreMath::round1(ScoreMath::deviation($perMaterial)),
                ...$experience['stats'],
                'situations' => ScoreMath::round1($situations),
                // Without peers the gap is between the self-image and the situations (18 · 18.4).
                'self_gap' => ! $main->hasPeers() && $experience['value'] !== null && $situations !== null
                    ? ScoreMath::round1($experience['value'] - $situations)
                    : null,
            ], $experience['value']);
            $keep[] = $row->id;

            $this->tracesForValue($row, $materials, $scores, (int) $item['value_id'], $main);
        }

        // Folyamatok: the point of the process diagnosis (13 · 13.3).
        foreach ($processDiagnoses as $processId => $processDiagnosis) {
            $experience = ScoreMath::mean($processDiagnosis->valueRows()->pluck('experience')->filter(fn ($value) => $value !== null)->map(fn ($value) => (float) $value)->values()->all());

            $row = $this->writeRow($diagnosis, ['kind' => DiagnosisRowKind::Process, 'process_id' => $processId], [
                'position' => $position++,
            ], $processDiagnosis->score_state === ScoreState::InsufficientData ? null : $processDiagnosis->score, [
                'n' => $processDiagnosis->aggregation['occasions'] ?? 0,
                'insufficient' => $processDiagnosis->score_state === ScoreState::InsufficientData,
                'single_occasion' => $processDiagnosis->aggregation['single_occasion'] ?? false,
                'process_diagnosis_id' => $processDiagnosis->id,
            ], ScoreMath::round1($experience), insufficient: $processDiagnosis->score_state === ScoreState::InsufficientData);
            $keep[] = $row->id;

            $this->tracesForProcess($row, $materials, $scores, $processId, $main);
            $this->occasionTraces($row, $processDiagnosis, $main);
        }

        // Területek: scored by hand in the reading, Teljes only (18 · 18.1).
        if (! $main->isSnapshot()) {
            foreach (Area::query()->orderBy('position')->get() as $area) {
                $row = $diagnosis->rows()->firstOrCreate(
                    ['kind' => DiagnosisRowKind::Area, 'area_id' => $area->id],
                    ['position' => $position, 'assigned_on' => $diagnosis->diagnosed_on, 'score_state' => ScoreState::Pending],
                );
                $row->update(['position' => $position++]);
                $keep[] = $row->id;
            }
        }

        // A márkád alapja: the experience from V5 and T4, the PHI by hand (18 · 18.4).
        foreach (TreeElement::cases() as $element) {
            $experience = $this->teamExperience($main, $experienceDiagnoses, fn (Diagnosis $experienceDiagnosis) => $experienceDiagnosis->treeRows->firstWhere('tree_element', $element));
            $row = $diagnosis->rows()->firstOrCreate(
                ['kind' => DiagnosisRowKind::TreeElement, 'tree_element' => $element],
                ['position' => $position, 'assigned_on' => $diagnosis->diagnosed_on],
            );
            $row->forceFill([
                'position' => $position++,
                'experience' => ScoreMath::round1($experience['value']),
                'experience_state' => $experience['value'] === null ? null : 'answered',
                'aggregation_stats' => [...($row->aggregation_stats ?? []), ...$experience['stats']],
                'score_state' => $row->score_state ?? ScoreState::Pending,
            ])->save();
            $keep[] = $row->id;
        }

        $diagnosis->rows()->whereNotIn('id', $keep)->delete();
    }

    /**
     * Writes the calculated value of a row; a row written by hand keeps its
     * value and only the automatic one changes (13 · 13.4).
     *
     * @param  array<string, mixed>  $identity
     * @param  array<string, mixed>  $attributes
     * @param  array<string, mixed>  $stats
     */
    private function writeRow(Diagnosis $diagnosis, array $identity, array $attributes, ?float $score, array $stats, ?float $experience, bool $insufficient = false): DiagnosisRow
    {
        $row = $diagnosis->rows()->firstOrNew($identity);
        $state = match (true) {
            $insufficient => ScoreState::InsufficientData,
            $score === null => ScoreState::NoTrace,
            default => ScoreState::Scored,
        };
        $rounded = ScoreMath::round1($score);

        // An approved row whose calculated value changes waits again, with the reason in the log (20, question 5).
        if ($row->exists && $row->approved_at !== null && $row->overridden_at === null
            && ($row->automatic_score !== $rounded || $row->automatic_score_state !== $state)) {
            $withdrawn = $this->consentWithdrawn || in_array($row->id, $this->withdrawnRowIds, true);
            app(ReadingService::class)->log($diagnosis, $row, $withdrawn ? 'fell_back_withdrawn' : 'fell_back', null, [
                'from' => $row->automatic_score_state === ScoreState::Scored ? $row->automatic_score : '–',
                'to' => $state === ScoreState::Scored ? $rounded : '–',
            ]);
            $row->forceFill(['approved_at' => null, 'approved_by' => null]);
        }

        $row->forceFill([
            ...$attributes,
            'assigned_on' => $row->assigned_on ?? $diagnosis->diagnosed_on,
            'automatic_score' => $rounded,
            'automatic_score_state' => $state,
            ...($row->overridden_at === null ? ['score' => $rounded, 'score_state' => $state] : []),
            'experience' => ScoreMath::round1($experience),
            'experience_state' => $experience === null ? null : 'answered',
            // The % and the step count from the unrounded value (18 · 18.4).
            'aggregation_stats' => [...$stats, 'raw' => $score],
        ])->save();

        return $row;
    }

    /**
     * The Megélés subdiagnoses of the leader and the peers, without withdrawn ones (25 · 25.6).
     *
     * @return Collection<int, Diagnosis>
     */
    private function experienceDiagnoses(MainDiagnosis $main): Collection
    {
        return Diagnosis::query()
            ->where('parent_id', $main->diagnosis_id)
            ->where('diagnosis_type_id', DiagnosisType::byKey(DiagnosisType::EXPERIENCE)->id)
            ->whereNull('excluded_at')
            ->whereNotIn('user_id', $this->withdrawnUserIds($main))
            ->with(['valueRows', 'treeRows'])
            ->get();
    }

    /**
     * The V11·c answers of the diagnosis' occasions (12 · 12.4).
     *
     * @return Collection<int, OccasionExperience>
     */
    private function situationExperiences(MainDiagnosis $main): Collection
    {
        return OccasionExperience::query()
            ->where('main_diagnosis_id', $main->id)
            ->whereNotNull('submitted_at')
            ->whereNotIn('user_id', $this->withdrawnUserIds($main))
            ->get();
    }

    /**
     * The team experience: the leader and the peers with equal weight, the
     * leader as one person, without "nem tudom" (18 · 18.4).
     *
     * @param  Collection<int, Diagnosis>  $experienceDiagnoses
     * @param  callable(Diagnosis): ?DiagnosisRow  $rowOf
     * @return array{value: ?float, stats: array<string, mixed>}
     */
    private function teamExperience(MainDiagnosis $main, Collection $experienceDiagnoses, callable $rowOf): array
    {
        $leader = [];
        $peers = [];
        $leaderIds = $main->leaderIds();

        foreach ($experienceDiagnoses as $experienceDiagnosis) {
            $row = $rowOf($experienceDiagnosis);

            if ($row === null || $row->experience === null) {
                continue;
            }

            // Several leaders: each counts as one person, their mean is the leader's number (17 · 17.2).
            if (in_array($experienceDiagnosis->user_id, $leaderIds, true)) {
                $leader[] = (float) $row->experience;
            } else {
                $peers[] = (float) $row->experience;
            }
        }

        $all = [...$leader, ...$peers];

        return [
            'value' => ScoreMath::mean($all),
            'stats' => [
                'leader' => ScoreMath::round1(ScoreMath::mean($leader)),
                'leader_count' => count($leader),
                'peers' => ScoreMath::round1(ScoreMath::mean($peers)),
                'peer_count' => count($peers),
            ],
        ];
    }

    /**
     * @param  Collection<int, OccasionExperience>  $experiences
     * @return array{value: ?float, stats: array<string, mixed>}
     */
    private function experienceOf(Collection $experiences, string $key, MainDiagnosis $main): array
    {
        $answered = $experiences->filter(fn (OccasionExperience $answer) => ScoreMath::numericAnswers([$answer->answers[$key] ?? null]) !== []);
        $leaderIds = $main->leaderIds();
        $leader = ScoreMath::numericAnswers($answered->whereIn('user_id', $leaderIds)->map(fn (OccasionExperience $answer) => $answer->answers[$key]));
        $peerAnswers = $answered->whereNotIn('user_id', $leaderIds);
        $peers = ScoreMath::numericAnswers($peerAnswers->map(fn (OccasionExperience $answer) => $answer->answers[$key]));

        return [
            'value' => ScoreMath::mean([...$leader, ...$peers]),
            'stats' => [
                'leader' => ScoreMath::round1(ScoreMath::mean($leader)),
                'leader_count' => count($leader),
                'peers' => ScoreMath::round1(ScoreMath::mean($peers)),
                // People, not answers: one peer on three occasions is one (13 · 13.3).
                'peer_count' => $peerAnswers->pluck('user_id')->unique()->count(),
            ],
        ];
    }

    /**
     * @param  Collection<int, Material>  $materials
     * @param  Collection<int, Collection<int, MaterialValueScore>>  $scores
     */
    private function tracesForValue(DiagnosisRow $row, Collection $materials, Collection $scores, int $valueId, MainDiagnosis $main): void
    {
        $this->syncTraces($row, $materials->flatMap(fn (Material $material) => $scores->get($material->id, collect())
            ->filter(fn (MaterialValueScore $score) => $score->value_id === $valueId && $score->state === ScoreResultState::Scored)
            ->flatMap(fn (MaterialValueScore $score) => collect($score->detection_ids)->map(fn (int $id) => ['detection' => $id, 'material' => $material]))), $main);
    }

    /**
     * @param  Collection<int, Material>  $materials
     * @param  Collection<int, Collection<int, MaterialValueScore>>  $scores
     */
    private function tracesForProcess(DiagnosisRow $row, Collection $materials, Collection $scores, int $processId, MainDiagnosis $main): void
    {
        $processIds = [$processId, ...Process::query()->where('parent_id', $processId)->pluck('id')->all()];

        $this->syncTraces($row, $materials
            ->filter(fn (Material $material) => $material->occasion !== null && in_array($material->occasion->process_id, $processIds, true))
            ->flatMap(fn (Material $material) => $scores->get($material->id, collect())
                ->where('state', ScoreResultState::Scored)
                ->flatMap(fn (MaterialValueScore $score) => collect($score->detection_ids)->map(fn (int $id) => ['detection' => $id, 'material' => $material]))), $main);
    }

    /**
     * A process row's traces from its occasions, not from a detection
     * (18 · 18.2): what the calendar shows, and the V11·c notes of the
     * people who were there. Kept by their key, so the admin's choices stay.
     */
    private function occasionTraces(DiagnosisRow $row, Diagnosis $processDiagnosis, MainDiagnosis $main): void
    {
        $occasionIds = collect($processDiagnosis->aggregation['used'] ?? [])->pluck('id')->all();
        $keep = [];

        $fromCalendar = ProcessOccasion::query()->whereIn('id', $occasionIds)->where('source', 'calendar')->orderBy('occurred_at')->get();

        if ($fromCalendar->isNotEmpty()) {
            $first = $fromCalendar->first()->occurred_at;
            $last = $fromCalendar->last();
            $keep[] = EvidenceTrace::query()->updateOrCreate(
                ['diagnosis_row_id' => $row->id, 'auto_key' => 'calendar'],
                [
                    'process_occasion_id' => $last->id,
                    'quote' => $fromCalendar->count() === 1
                        ? __('report.trace.calendar_one', ['date' => $first->format('m.d.')])
                        : __('report.trace.calendar', ['count' => $fromCalendar->count(), 'from' => $first->format('m.d.'), 'to' => $last->occurred_at->format('m.d.')]),
                    'source_type' => EvidenceTrace::SOURCE_CALENDAR,
                    'role' => null,
                    'recorded_on' => $last->occurred_at->toDateString(),
                ],
            )->id;
        }

        $notes = OccasionExperience::query()
            ->where('main_diagnosis_id', $main->id)
            ->whereIn('process_occasion_id', $occasionIds)
            ->whereNotNull('submitted_at')
            ->whereNotIn('user_id', $this->withdrawnUserIds($main))
            ->whereNotNull('note')
            ->where('note', '!=', '')
            ->get();

        foreach ($notes as $note) {
            $keep[] = EvidenceTrace::query()->updateOrCreate(
                ['diagnosis_row_id' => $row->id, 'auto_key' => 'experience:'.$note->id],
                [
                    'material_id' => $note->material_id,
                    'process_occasion_id' => $note->process_occasion_id,
                    'quote' => $note->note,
                    'source_type' => EvidenceTrace::SOURCE_EXPERIENCE,
                    'role' => $this->roleOf($main, $note->user_id),
                    'user_id' => $note->user_id,
                    'recorded_on' => $note->submitted_at->toDateString(),
                ],
            )->id;
        }

        $row->traces()->whereNotNull('auto_key')->whereNotIn('id', $keep)->delete();
    }

    /**
     * Keeps one trace per detection, so the claims' references stay (18 · 18.2, 20).
     *
     * @param  Collection<int, array{detection: int, material: Material}>  $sources
     */
    private function syncTraces(DiagnosisRow $row, Collection $sources, MainDiagnosis $main): void
    {
        $sources = $sources->unique('detection');
        $detections = RawDetection::query()->whereIn('id', $sources->pluck('detection'))->whereNull('excluded_at')->get()->keyBy('id');
        $keep = [];

        foreach ($sources as $source) {
            $detection = $detections->get($source['detection']);

            if ($detection === null) {
                continue;
            }

            $material = $source['material'];
            $trace = EvidenceTrace::query()->updateOrCreate(
                ['diagnosis_row_id' => $row->id, 'raw_detection_id' => $detection->id],
                [
                    'material_id' => $material->id,
                    'process_occasion_id' => $material->process_occasion_id,
                    'quote' => $detection->quote,
                    'source_type' => EvidenceTrace::sourceTypeFor($material),
                    'role' => $this->roleOf($main, $material->user_id),
                    'user_id' => $material->user_id,
                    'recorded_on' => ($material->occasion?->occurred_at ?? $material->created_at)->toDateString(),
                ],
            );
            $keep[] = $trace->id;
        }

        // Traces added or chosen by hand stay (20 · 20.2).
        $row->traces()->whereNotNull('raw_detection_id')->whereNull('created_by')->whereNotIn('id', $keep)->delete();
    }

    private function roleOf(MainDiagnosis $main, ?int $userId): string
    {
        return match (true) {
            $userId === null => 'external',
            in_array($userId, $main->leaderIds(), true) => 'leader',
            $main->participants()->where('user_id', $userId)->where('role', ParticipantRole::Peer)->exists() => 'peer',
            default => 'external',
        };
    }

    /**
     * The ring, the step, the points, the biggest gap and the threshold (18 · 18.3, 18.4, 18.6).
     * Also after a correction of a published diagnosis, from its rows only (21 · 21.4).
     */
    public function summarize(MainDiagnosis $main): void
    {
        $rows = $main->diagnosis->rows()->get();
        $scored = $rows->filter(fn (DiagnosisRow $row) => $row->score_state === ScoreState::Scored && $row->score !== null);
        // A row written by hand counts with its own value, a calculated one unrounded (18 · 18.4).
        $scores = $scored->map(fn (DiagnosisRow $row) => (float) ($row->overridden_at === null ? ($row->aggregation_stats['raw'] ?? $row->score) : $row->score))->values()->all();
        $gapOf = fn (DiagnosisRow $row) => $main->hasPeers() ? $row->gap() : ($row->aggregation_stats['self_gap'] ?? null);

        $gapRow = $rows
            ->filter(fn (DiagnosisRow $row) => in_array($row->kind, [DiagnosisRowKind::Value, DiagnosisRowKind::TreeElement], true) && $gapOf($row) !== null)
            ->sortByDesc(fn (DiagnosisRow $row) => abs($gapOf($row)))
            ->first()
            ?->loadMissing(['value', 'process', 'area']);

        $peersAnswered = $this->experienceDiagnoses($main)->whereNotIn('user_id', $main->leaderIds())->count();

        $main->forceFill([
            'calculation' => [
                'ring' => ScoreMath::ringPercent($scores),
                'step' => ScoreMath::step($scores),
                ...ScoreMath::points($scores),
                'measuring_points' => count($scores),
                'biggest_gap' => $gapRow === null ? null : [
                    'row_id' => $gapRow->id,
                    'label' => $gapRow->label(),
                    'experience' => $gapRow->experience,
                    'score' => $main->hasPeers() ? $gapRow->score : ($gapRow->aggregation_stats['situations'] ?? null),
                    'gap' => $gapOf($gapRow),
                ],
                'peers_answered' => $peersAnswered,
                'threshold_met' => ! $main->hasPeers() || $peersAnswered >= ThresholdPolicy::PEERS,
                // The state of the reading's AI drafts stays (18 · 18.3).
                'drafts' => $main->calculation['drafts'] ?? null,
            ],
            'calculated_at' => now(),
        ])->save();

        if ($main->calculation['threshold_met']) {
            app(InboxService::class)->closeAutomatically('threshold:'.$main->id);
        }
    }
}
