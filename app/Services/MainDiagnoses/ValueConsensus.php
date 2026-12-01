<?php

namespace App\Services\MainDiagnoses;

use App\Enums\DiagnosisStep;
use App\Enums\MainDiagnosisSubject;
use App\Models\MainDiagnosis;
use App\Models\MainDiagnosisValueApproval;
use App\Models\Membership;
use App\Models\OrganizationValueSet;
use App\Models\User;
use App\Services\Organizations\OrganizationValueSetService;
use Illuminate\Support\Collection;

/**
 * Several leaders agree on the organization values and the brand base
 * (08 · 8.6): the leaders who may edit them (the organization's leaders,
 * 17 · 17.3) each approve them. An approval holds while the value set says
 * the same as what was approved, so any change, by a leader, the admin or
 * another team's diagnosis, asks everyone again. The two steps are approved
 * apart. With one such leader nothing changes: "Tovább" is enough.
 */
class ValueConsensus
{
    public const STEPS = [DiagnosisStep::OrganizationValues, DiagnosisStep::Brand];

    public function __construct(private OrganizationValueSetService $valueSets) {}

    /**
     * The leaders who edit, so approve, the organization values.
     *
     * @return Collection<int, User>
     */
    public function approvers(MainDiagnosis $main): Collection
    {
        if ($main->subject !== MainDiagnosisSubject::Team) {
            return collect();
        }

        $editorIds = Membership::query()
            ->where('organization_id', $main->diagnosis->organization_id)
            ->where('is_organization_leader', true)
            ->whereIn('user_id', $main->leaderIds())
            ->pluck('user_id');

        return $main->leaders->filter(fn (User $leader) => $editorIds->contains($leader->id))->values();
    }

    public function isRequired(MainDiagnosis $main): bool
    {
        return $this->approvers($main)->count() >= 2;
    }

    /**
     * "Jóváhagyom": the working copy is recorded as a version (08 · 8.4), and
     * the leader's approval points at it.
     */
    public function approve(MainDiagnosis $main, User $leader, DiagnosisStep $step): void
    {
        if (! in_array($step, self::STEPS, true) || ! $this->approvers($main)->contains('id', $leader->id)) {
            return;
        }

        $set = $this->valueSets->forOrganization($main->diagnosis->organization);
        $version = $set->recordVersion() ?? $set->latestVersion()->first();

        if ($version === null) {
            return;
        }

        MainDiagnosisValueApproval::query()->updateOrCreate(
            ['main_diagnosis_id' => $main->id, 'user_id' => $leader->id, 'step' => $step],
            ['version_id' => $version->id],
        );
    }

    /**
     * Each approver, and whether their approval still holds.
     *
     * @return list<array{user: User, approved: bool}>
     */
    public function status(MainDiagnosis $main, DiagnosisStep $step): array
    {
        $approvers = $this->approvers($main);

        if ($approvers->isEmpty()) {
            return [];
        }

        $current = OrganizationValueSet::approvedPart($this->valueSets->forOrganization($main->diagnosis->organization)->versionSnapshot(), $step);
        $approvals = MainDiagnosisValueApproval::query()
            ->where('main_diagnosis_id', $main->id)
            ->where('step', $step)
            ->with('version')
            ->get()
            ->keyBy('user_id');

        return $approvers->map(fn (User $leader) => [
            'user' => $leader,
            'approved' => ($approval = $approvals->get($leader->id)) !== null
                && $approval->version !== null
                && OrganizationValueSet::approvedPart($approval->version->snapshot, $step) === $current,
        ])->all();
    }

    public function hasApproved(MainDiagnosis $main, User $leader, DiagnosisStep $step): bool
    {
        return collect($this->status($main, $step))->contains(fn (array $row) => $row['user']->id === $leader->id && $row['approved']);
    }

    /**
     * The other approvers whose approval is still missing.
     *
     * @return list<string>
     */
    public function awaiting(MainDiagnosis $main, DiagnosisStep $step, ?User $except = null): array
    {
        return collect($this->status($main, $step))
            ->reject(fn (array $row) => $row['approved'] || $row['user']->id === $except?->id)
            ->map(fn (array $row) => $row['user']->name)
            ->values()
            ->all();
    }
}
