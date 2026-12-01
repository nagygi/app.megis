<?php

namespace App\Services\MainDiagnoses;

use App\Enums\DiagnosisCreator;
use App\Enums\DiagnosisStep;
use App\Enums\MainDiagnosisStage;
use App\Enums\MainDiagnosisSubject;
use App\Enums\MembershipStatus;
use App\Enums\ParticipantRole;
use App\Events\TeamMemberAdded;
use App\Exceptions\DiagnosisException;
use App\Exceptions\HeadcountLimitReachedException;
use App\Jobs\RecalculateMainDiagnosis;
use App\Mail\DiagnosisLeaderInvitationMail;
use App\Mail\DiagnosisPeerInvitationMail;
use App\Models\DiagnosisType;
use App\Models\MainDiagnosis;
use App\Models\MainDiagnosisParticipant;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use App\Services\Diagnoses\DiagnosisService;
use App\Services\Inbox\InboxScanner;
use App\Services\Inbox\InboxService;
use App\Services\Organizations\MembershipService;
use App\Services\Organizations\OrganizationValueSetService;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * Starting and changing a main diagnosis (17): A1, the leader's invitation
 * (the first gate), "Indul a diagnózis" with the peers' invitations (23 · 23.4,
 * 25 · 25.1), changes until reading (17 · 17.7) and closing.
 *
 * @phpstan-type MainDiagnosisData array{
 *     organization_id: int,
 *     subject: string,
 *     team_id?: ?int,
 *     new_team_name?: ?string,
 *     member_ids?: list<int>,
 *     new_members?: list<array{first_name: string, last_name: string, email: string, peer: bool}>,
 *     leader_ids?: list<int>,
 *     new_leaders?: list<array{first_name: string, last_name: string, email: string}>,
 *     excluded_peer_ids?: list<int>,
 *     starts_on?: ?string,
 *     publishes_on: string,
 *     show_peer_quotes: bool,
 *     name?: ?string,
 * }
 */
class MainDiagnosisService
{
    public function __construct(
        private DiagnosisService $diagnoses,
        private MembershipService $memberships,
        private OrganizationValueSetService $valueSets,
        private StageMachine $stages,
        private StepProgress $progress,
    ) {}

    /**
     * "Mentés vázlatként" on A1: nothing is sent yet.
     *
     * @param  MainDiagnosisData  $data
     */
    public function create(array $data, User $actor): MainDiagnosis
    {
        $organization = Organization::query()->with('product')->findOrFail($data['organization_id']);
        $product = $organization->product;

        if ($product === null || ! $product->hasDiagnosisFlow()) {
            throw new DiagnosisException(__('admin.main_diagnoses.no_flow'));
        }

        return DB::transaction(function () use ($data, $actor, $organization, $product): MainDiagnosis {
            $subject = $organization->isIndividual() ? MainDiagnosisSubject::Individual : MainDiagnosisSubject::from($data['subject']);
            $team = $subject === MainDiagnosisSubject::Team ? $this->resolveTeam($organization, $data) : null;
            $notPeerIds = $team === null ? [] : $this->addTeamMembers($organization, $team, $data, $actor);
            $leaders = $this->resolveLeaders($organization, $subject, $team, $data, $actor);
            $leader = $leaders->first();
            $startsOn = filled($data['starts_on'] ?? null) ? CarbonImmutable::parse($data['starts_on']) : null;

            $diagnosis = $this->diagnoses->create([
                'name' => filled($data['name'] ?? null)
                    ? trim($data['name'])
                    : $this->defaultName($this->subjectName($organization, $subject, $team?->name, $leader) ?? '', $product->name, $startsOn),
                'organization_id' => $organization->id,
                'level' => $subject->level(),
                'team_id' => $team?->id,
                'user_id' => $subject === MainDiagnosisSubject::Person ? $leader->id : null,
                'diagnosis_type_id' => DiagnosisType::byKey(DiagnosisType::MAIN)->id,
                'diagnosed_on' => ($startsOn ?? today())->toDateString(),
                'diagnosed_until' => $data['publishes_on'],
            ], DiagnosisCreator::Admin);

            $main = MainDiagnosis::create([
                'diagnosis_id' => $diagnosis->id,
                'subject' => $subject,
                'product_id' => $product->id,
                'product_key' => $product->key,
                'product_name' => $product->name,
                'stage' => MainDiagnosisStage::Draft,
                'starts_on' => $startsOn?->toDateString(),
                'publishes_on' => $data['publishes_on'],
                'show_peer_quotes' => $data['show_peer_quotes'],
            ]);

            foreach ($leaders as $each) {
                $main->participants()->create(['user_id' => $each->id, 'role' => ParticipantRole::Leader]);
            }

            $this->syncPeers($main, [...($data['excluded_peer_ids'] ?? []), ...$notPeerIds]);

            $diagnosis->transitions()->latest('id')->first()?->update(['to_stage' => MainDiagnosisStage::Draft]);

            return $main;
        });
    }

    /**
     * Before the invitation everything but the organization can change; after
     * it, until reading, only the time window, the peers and the quote
     * visibility (17 · 17.7).
     *
     * @param  array{starts_on?: ?string, publishes_on: string, show_peer_quotes: bool, excluded_peer_ids?: list<int>, name?: ?string}  $data
     */
    public function update(MainDiagnosis $main, array $data): void
    {
        if (! in_array($main->stage, [MainDiagnosisStage::Draft, MainDiagnosisStage::Invited, MainDiagnosisStage::Filling, MainDiagnosisStage::Running], true)) {
            throw new DiagnosisException(__('admin.main_diagnoses.locked_after_reading'));
        }

        $previousPublishing = $main->publishes_on?->toDateString();

        DB::transaction(function () use ($main, $data): void {
            $startsOn = filled($data['starts_on'] ?? null) ? $data['starts_on'] : null;

            $main->update([
                'starts_on' => $startsOn,
                'publishes_on' => $data['publishes_on'],
                'show_peer_quotes' => $data['show_peer_quotes'],
            ]);

            $main->diagnosis->update([
                ...(filled($data['name'] ?? null) ? ['name' => trim($data['name'])] : []),
                'diagnosed_on' => $startsOn ?? $main->diagnosis->diagnosed_on->toDateString(),
                'diagnosed_until' => $data['publishes_on'],
            ]);

            $added = $this->syncPeers($main, $data['excluded_peer_ids'] ?? []);

            // Peers added while the diagnosis runs get their invitation at once (25 · 25.1).
            if ($main->stage === MainDiagnosisStage::Running) {
                foreach ($added as $peer) {
                    $this->invitePeer($peer);
                }
            }
        });

        // A new publishing day is told to the leader (19 · 19.4).
        if ($previousPublishing !== $main->refresh()->publishes_on->toDateString()) {
            app(DiagnosisRunService::class)->notifyWindowChanged($main);
        }
    }

    /**
     * Why "Meghívó küldése" is greyed out, if it is (17 · 17.2).
     *
     * @return list<string>
     */
    public function invitationBlockers(MainDiagnosis $main): array
    {
        $organization = $main->diagnosis->organization;
        $blockers = [];

        if ($organization->contact_admin_id === null) {
            $blockers[] = __('admin.main_diagnoses.blocker_contact');
        }

        if ($main->subject !== MainDiagnosisSubject::Individual
            && ! $main->leaders->contains(fn (User $leader) => $this->isOrganizationLeader($organization, $leader))
            && ($organization->valueSet()->first()?->items()->count() ?? 0) === 0) {
            $blockers[] = __('admin.main_diagnoses.blocker_values');
        }

        $memberships = Membership::query()->whereBelongsTo($organization)->whereIn('user_id', $main->leaderIds())->get()->keyBy('user_id');

        foreach ($main->leaders as $leader) {
            $membership = $memberships->get($leader->id);

            if ($membership === null || $membership->status === MembershipStatus::Inactive) {
                $blockers[] = __('admin.main_diagnoses.blocker_leader_inactive', ['name' => $leader->name]);
            }
        }

        return $blockers;
    }

    /**
     * "Meghívó küldése": the first gate; the leaders' invitations go out only
     * from here, to every leader at once (17 · 17.2).
     */
    public function invite(MainDiagnosis $main, User $actor): void
    {
        if ($blockers = $this->invitationBlockers($main)) {
            throw new DiagnosisException(implode(' ', $blockers));
        }

        DB::transaction(function () use ($main, $actor): void {
            $this->stages->transition($main, MainDiagnosisStage::Invited, $actor);

            foreach ($main->leaders as $leader) {
                $this->sendLeaderInvitation($main, $leader, $actor);
            }
        });
    }

    /**
     * Another leader of a team's diagnosis until reading (17 · 17.7). They get
     * the "csapat vezető" tag in the team and stop being a peer of the same
     * diagnosis. No e-mail goes out: A1 sends the invitation on its own button.
     */
    public function addLeader(MainDiagnosis $main, User $user): void
    {
        $this->ensureLeadersEditable($main);

        if ($main->subject !== MainDiagnosisSubject::Team || $main->isLeader($user)) {
            return;
        }

        DB::transaction(function () use ($main, $user): void {
            $main->participants()->where('role', ParticipantRole::Peer)->where('user_id', $user->id)->update(['excluded_at' => now()]);
            $main->participants()->updateOrCreate(
                ['user_id' => $user->id, 'role' => ParticipantRole::Leader],
                ['replaced_at' => null, 'excluded_at' => null, 'opened_at' => null, 'invited_at' => null],
            );
            $main->diagnosis->team?->users()->syncWithoutDetaching([$user->id => ['is_leader' => true]]);
        });

        $main->unsetRelation('leaders');

        // Each leader counts as one person in the team experience (18 · 18.4).
        RecalculateMainDiagnosis::dispatch($main);
    }

    /**
     * A leader taken off a team's diagnosis; one always stays (17 · 17.7).
     * Their answers stay, and they become a peer while in the team, invited
     * at once if it runs (25 · 25.1).
     */
    public function removeLeader(MainDiagnosis $main, User $user): void
    {
        $this->ensureLeadersEditable($main);

        if (! $main->isLeader($user)) {
            return;
        }

        if (count($main->leaderIds()) < 2) {
            throw new DiagnosisException(__('admin.main_diagnoses.last_leader'));
        }

        DB::transaction(function () use ($main, $user): void {
            $main->participants()
                ->where('role', ParticipantRole::Leader)
                ->where('user_id', $user->id)
                ->whereNull('replaced_at')
                ->update(['replaced_at' => now()]);
            $main->unsetRelation('leaders');

            $this->makePeerIfInTeam($main, $user);
        });

        RecalculateMainDiagnosis::dispatch($main);
    }

    /**
     * The one leader is replaced with a confirmation: a person's own diagnosis
     * (17 · 17.7), or a team's with a single leader. The old leader's answers
     * stay; no e-mail goes out to the new one.
     */
    public function changeLeader(MainDiagnosis $main, User $newLeader): void
    {
        $this->ensureLeadersEditable($main);

        if ($main->leaderIds() === [$newLeader->id]) {
            return;
        }

        $oldLeaders = $main->leaders;

        DB::transaction(function () use ($main, $newLeader, $oldLeaders): void {
            $main->participants()
                ->where('role', ParticipantRole::Leader)
                ->whereNull('replaced_at')
                ->update(['replaced_at' => now()]);

            // The new leader is no longer a peer of the same diagnosis.
            $main->participants()->where('role', ParticipantRole::Peer)->where('user_id', $newLeader->id)->update(['excluded_at' => now()]);

            $main->participants()->updateOrCreate(
                ['user_id' => $newLeader->id, 'role' => ParticipantRole::Leader],
                ['replaced_at' => null, 'excluded_at' => null, 'opened_at' => null, 'invited_at' => null],
            );
            $main->unsetRelation('leaders');

            $diagnosis = $main->diagnosis;

            if ($main->subject === MainDiagnosisSubject::Team && $diagnosis->team !== null) {
                $diagnosis->team->users()->syncWithoutDetaching([$newLeader->id => ['is_leader' => true]]);

                foreach ($oldLeaders as $oldLeader) {
                    $this->makePeerIfInTeam($main, $oldLeader);
                }
            }

            if ($main->subject === MainDiagnosisSubject::Person) {
                $diagnosis->update(['user_id' => $newLeader->id]);
            }
        });

        RecalculateMainDiagnosis::dispatch($main);
    }

    /**
     * "Lezárva": from any stage; closed before reading the status stays Draft (plan 3.6).
     */
    public function close(MainDiagnosis $main, User $actor): void
    {
        $this->stages->transition($main, MainDiagnosisStage::Closed, $actor);
    }

    /**
     * The first signed-in view of V1 or T1; the leader's moves the stage to
     * "Kitöltés" (17 · 17.5). Opening on someone's behalf does not count (plan 3.2).
     */
    public function opened(MainDiagnosis $main, MainDiagnosisParticipant $participant): void
    {
        if ($participant->opened_at === null) {
            $participant->update(['opened_at' => now()]);
            app(InboxService::class)->closeAutomatically(...InboxScanner::invitationKeys($participant->id));
        }

        if ($participant->role === ParticipantRole::Leader && $main->stage === MainDiagnosisStage::Invited) {
            $this->stages->transition($main, MainDiagnosisStage::Filling, $participant->loadMissing('user')->user);
        }
    }

    /**
     * "Indul a diagnózis" on V9 (23 · 23.4): every step done, the value set
     * version is recorded, the peers get their invitations.
     */
    public function start(MainDiagnosis $main, User $leader): void
    {
        if (! $main->isLeader($leader) || ! $main->stage->isBeforeRunning() || $main->stage === MainDiagnosisStage::Draft) {
            throw new DiagnosisException(__('diagnosis.cannot_start'));
        }

        $missing = $this->progress->forLeader($main, $leader)->firstMissing(except: DiagnosisStep::Visibility);

        if ($missing !== null) {
            throw new DiagnosisException(__('diagnosis.step_missing', ['step' => $missing->step->label()]));
        }

        // Every leader is done before it runs (23 · 23.4).
        if ($waiting = $this->progress->unfinishedLeaders($main)) {
            throw new DiagnosisException(__('diagnosis.visibility.waiting_for', ['names' => MainDiagnosis::joinNames(array_column($waiting, 'name'))]));
        }

        DB::transaction(function () use ($main, $leader): void {
            $valueSet = $this->valueSets->forOrganization($main->diagnosis->organization);
            $valueSet->recordVersion();

            $main->update(['value_set_version_id' => $valueSet->latestVersion()->first()?->id]);
            $this->stages->transition($main, MainDiagnosisStage::Running, $leader);

            foreach ($main->peers()->with('user')->get() as $peer) {
                $this->invitePeer($peer->setRelation('mainDiagnosis', $main));
            }
        });

        // The rows of the four blocks exist from the start (18 · 18.1).
        RecalculateMainDiagnosis::dispatch($main);
    }

    /**
     * A user put into the team while its diagnosis runs becomes a peer until
     * reading starts (17 · 17.2) and is invited at once if it already runs (25 · 25.1).
     */
    public function teamMemberAdded(Team $team, User $user): void
    {
        $mains = MainDiagnosis::query()
            ->acceptingInput()
            ->where('subject', MainDiagnosisSubject::Team)
            ->whereHas('diagnosis', fn ($query) => $query->where('team_id', $team->id))
            ->get();

        foreach ($mains as $main) {
            if (! $main->hasPeers() || $main->isLeader($user)) {
                continue;
            }

            $peer = $main->participants()->firstOrCreate(['user_id' => $user->id, 'role' => ParticipantRole::Peer]);

            if ($peer->excluded_at === null && $main->stage === MainDiagnosisStage::Running && $peer->invited_at === null) {
                $this->invitePeer($peer);
            }
        }
    }

    /**
     * The peer's e-mail: registration for a new account, the T1 link for an
     * existing one (25 · 25.1). Also the resend of 19 and 22.
     */
    public function invitePeer(MainDiagnosisParticipant $peer, ?User $actor = null): bool
    {
        $main = $peer->mainDiagnosis;
        $organization = $main->diagnosis->organization;
        $membership = Membership::query()->whereBelongsTo($organization)->where('user_id', $peer->user_id)->first();

        if ($membership === null || $membership->status === MembershipStatus::Inactive) {
            return false;
        }

        $token = $this->memberships->prepareInvitation($membership, $actor ?? $main->leaders->first());
        $peer->update(['invited_at' => now()]);

        Mail::to($peer->user->email)->queue(new DiagnosisPeerInvitationMail($main, $peer->user, $token));

        return true;
    }

    /**
     * "Új meghívó" from the Beérkező (22 · 22.2) or A1: a fresh link to that
     * leader or peer. An inactive member gets none.
     */
    public function resendInvitation(MainDiagnosisParticipant $participant, User $actor): bool
    {
        $main = $participant->mainDiagnosis;

        if ($participant->role === ParticipantRole::Leader) {
            $this->sendLeaderInvitation($main, $participant->user, $actor);

            return true;
        }

        return $this->invitePeer($participant, $actor);
    }

    /**
     * Main diagnoses the user takes part in that still take input (17 · 17.6).
     *
     * @return Collection<int, MainDiagnosis>
     */
    public function acceptingInputFor(User $user, Organization $organization): Collection
    {
        return MainDiagnosis::query()
            ->acceptingInput()
            ->withParticipant($user)
            ->whereHas('diagnosis', fn ($query) => $query->where('organization_id', $organization->id))
            ->with('diagnosis.team', 'diagnosis.organization', 'diagnosis.user', 'leaders')
            ->get()
            // A peer joins once the diagnosis runs and they started on T1.
            ->filter(fn (MainDiagnosis $main) => $main->isLeader($user)
                || ($main->stage === MainDiagnosisStage::Running && $main->participantFor($user, ParticipantRole::Peer)?->started_at !== null))
            ->values();
    }

    public function isOrganizationLeader(Organization $organization, User $user): bool
    {
        return Membership::query()
            ->whereBelongsTo($organization)
            ->where('user_id', $user->id)
            ->where('is_organization_leader', true)
            ->exists();
    }

    /**
     * What a leader will see on first entry (V1) before there is a diagnosis to
     * count with: the steps of the subject and product, "A szervezet értékei" and
     * "A márkád alapja" read-only for a leader who is not the organization's
     * (17 · 17.3). The A1 preview and the organization home read it (26 · 26.4).
     */
    public function previewSteps(Organization $organization, MainDiagnosisSubject $subject, ?User $leader): StepList
    {
        $isOrganizationLeader = $subject === MainDiagnosisSubject::Individual
            || ($leader !== null && $this->isOrganizationLeader($organization, $leader));

        return new StepList(array_map(function (DiagnosisStep $step) use ($isOrganizationLeader): StepState {
            $readonly = ! $isOrganizationLeader && in_array($step, [DiagnosisStep::OrganizationValues, DiagnosisStep::Brand], true);

            return new StepState(
                step: $step,
                done: false,
                readonly: $readonly,
                minutes: $readonly ? (int) config('diagnosis.readonly_step_minutes') : $step->minutes(),
            );
        }, MainDiagnosis::stepsFor($subject, $organization->product?->key)));
    }

    /**
     * A peer's steps in a product, none of them done yet (25 · 25.3, 26 · 26.4).
     */
    public function previewPeerSteps(?string $productKey): StepList
    {
        return new StepList(array_map(fn (DiagnosisStep $step) => new StepState(
            step: $step,
            done: false,
            readonly: false,
            minutes: $step->minutes(),
        ), MainDiagnosis::peerStepsFor($productKey)));
    }

    /**
     * Team members who can be peers: everyone but the leaders, whatever their tags (17 · 17.2).
     *
     * @param  list<int>  $leaderIds
     * @return Collection<int, User>
     */
    public function teamPeerCandidates(Team $team, array $leaderIds): Collection
    {
        return $team->users()
            ->whereHas('memberships', fn ($query) => $query
                ->where('organization_id', $team->organization_id)
                ->where('status', '!=', MembershipStatus::Inactive))
            ->whereNotIn('users.id', $leaderIds)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    /**
     * "{Csapat} · {Termék} · {kezdés}" (17 · 17.1). A1 offers it while the
     * admin fills the form, and a draft saved without a name gets it.
     */
    public function defaultName(string $subjectName, string $productName, ?CarbonInterface $startsOn): string
    {
        return mb_substr(implode(' · ', [$subjectName, $productName, ($startsOn ?? today())->format('Y.m.d.')]), 0, 255);
    }

    /**
     * Who the diagnosis is about, by name: the team (a new one has only its
     * name yet), the person, or the individual organization; null while A1
     * has not chosen it.
     */
    public function subjectName(Organization $organization, MainDiagnosisSubject $subject, ?string $teamName, ?User $leader): ?string
    {
        $name = match ($subject) {
            MainDiagnosisSubject::Team => $teamName,
            MainDiagnosisSubject::Person => $leader?->name,
            MainDiagnosisSubject::Individual => $organization->name,
        };

        return blank($name) ? null : trim($name);
    }

    private function sendLeaderInvitation(MainDiagnosis $main, User $leader, User $actor): void
    {
        $organization = $main->diagnosis->organization;
        $membership = Membership::query()->whereBelongsTo($organization)->where('user_id', $leader->id)->firstOrFail();
        $token = $this->memberships->prepareInvitation($membership, $actor);

        $main->leaderParticipants()->where('user_id', $leader->id)->update(['invited_at' => now()]);

        Mail::to($leader->email)->queue(new DiagnosisLeaderInvitationMail(
            $main,
            $leader,
            $actor,
            $token,
            $this->progress->forLeader($main, $leader)->totalMinutes(),
        ));
    }

    /**
     * @param  MainDiagnosisData  $data
     */
    private function resolveTeam(Organization $organization, array $data): Team
    {
        if (filled($data['new_team_name'] ?? null)) {
            return Team::create(['organization_id' => $organization->id, 'name' => trim($data['new_team_name'])]);
        }

        return Team::query()->whereBelongsTo($organization)->findOrFail($data['team_id'] ?? null);
    }

    /**
     * A1 puts users of the organization and new users into the team (17 · 17.2),
     * before the diagnosis exists, so its peers are taken from them. A new user
     * joins with the 02 rules, without an e-mail yet; a running diagnosis of the
     * team takes each of them as a peer, as from the team's own form.
     *
     * @param  MainDiagnosisData  $data
     * @return list<int> the new users A1 took off the peers
     *
     * @throws HeadcountLimitReachedException
     */
    private function addTeamMembers(Organization $organization, Team $team, array $data, User $actor): array
    {
        $inTeam = $team->users()->pluck('users.id');
        $joining = Membership::query()
            ->whereBelongsTo($organization)
            ->where('status', '!=', MembershipStatus::Inactive)
            ->whereIn('user_id', $data['member_ids'] ?? [])
            ->pluck('user_id')
            ->diff($inTeam);

        foreach ($joining as $userId) {
            $team->users()->attach($userId, ['is_leader' => false]);
            TeamMemberAdded::dispatch($team, User::query()->findOrFail($userId));
        }

        $notPeers = [];

        foreach ($data['new_members'] ?? [] as $member) {
            $membership = $this->memberships->add($organization, [
                'email' => $member['email'],
                'first_name' => filled($member['first_name'] ?? null) ? $member['first_name'] : null,
                'last_name' => filled($member['last_name'] ?? null) ? $member['last_name'] : null,
                'is_organization_leader' => false,
                'is_employee' => true,
                'is_partner' => false,
                'teams' => [$team->id => false],
            ], $actor, sendNow: false);

            if (! ($member['peer'] ?? true)) {
                $notPeers[] = $membership->user_id;
            }
        }

        return $notPeers;
    }

    /**
     * The leaders: a team's can be several, each with the "csapat vezető" tag
     * there (17 · 17.2, 02 · 2.6); a new one is added with the 02 rules,
     * without an e-mail yet. A person's diagnosis is led by the person, a
     * private person's by its only user.
     *
     * @param  MainDiagnosisData  $data
     * @return Collection<int, User>
     */
    private function resolveLeaders(Organization $organization, MainDiagnosisSubject $subject, ?Team $team, array $data, User $actor): Collection
    {
        if ($subject === MainDiagnosisSubject::Individual) {
            return collect([$organization->users()->firstOrFail()]);
        }

        $ids = array_values(array_unique(array_map('intval', $data['leader_ids'] ?? [])));

        if ($subject === MainDiagnosisSubject::Person) {
            $ids = array_slice($ids, 0, 1);
        }

        $existing = $organization->users()
            ->wherePivot('status', '!=', MembershipStatus::Inactive->value)
            ->whereIn('users.id', $ids)
            ->get()
            ->sortBy(fn (User $user) => array_search($user->id, $ids, true))
            ->values();

        $new = $subject !== MainDiagnosisSubject::Team ? collect() : collect($data['new_leaders'] ?? [])
            ->filter(fn (array $leader) => filled($leader['email'] ?? null))
            ->map(fn (array $leader) => $this->memberships->add($organization, [
                'email' => $leader['email'],
                'first_name' => $leader['first_name'] ?? null,
                'last_name' => $leader['last_name'] ?? null,
                'is_organization_leader' => false,
                'is_employee' => true,
                'is_partner' => false,
                'teams' => [],
            ], $actor, sendNow: false)->user);

        $leaders = $existing->concat($new)->values();

        if ($leaders->isEmpty() || count($existing) !== count($ids)) {
            throw new DiagnosisException(__('admin.main_diagnoses.leaders_required'));
        }

        if ($team !== null) {
            $team->users()->syncWithoutDetaching($leaders->mapWithKeys(fn (User $leader) => [$leader->id => ['is_leader' => true]])->all());
        }

        return $leaders;
    }

    /**
     * A leader taken off becomes a peer like the rest of the team, invited at
     * once if it runs (17 · 17.7, 25 · 25.1).
     */
    private function makePeerIfInTeam(MainDiagnosis $main, User $user): void
    {
        $team = $main->diagnosis->team;

        if (! $main->hasPeers() || $team === null || ! $this->teamPeerCandidates($team, $main->leaderIds())->contains('id', $user->id)) {
            return;
        }

        $peer = $main->participants()->updateOrCreate(
            ['user_id' => $user->id, 'role' => ParticipantRole::Peer],
            ['excluded_at' => null],
        );

        if ($main->stage === MainDiagnosisStage::Running && $peer->invited_at === null) {
            $this->invitePeer($peer->setRelation('mainDiagnosis', $main));
        }
    }

    /**
     * The leaders change until reading (17 · 17.7).
     */
    private function ensureLeadersEditable(MainDiagnosis $main): void
    {
        if (! $main->acceptsInput() && $main->stage !== MainDiagnosisStage::Draft) {
            throw new DiagnosisException(__('admin.main_diagnoses.locked_after_reading'));
        }
    }

    /**
     * Peers are the team's members except the leaders; A1 can take any of them off.
     *
     * @param  list<int>  $excludedUserIds
     * @return list<MainDiagnosisParticipant> peers that are newly on the list
     */
    private function syncPeers(MainDiagnosis $main, array $excludedUserIds): array
    {
        if (! $main->hasPeers()) {
            return [];
        }

        $team = $main->diagnosis->team;
        $added = [];

        foreach ($this->teamPeerCandidates($team, $main->leaderIds()) as $user) {
            $peer = $main->participants()->firstOrCreate(['user_id' => $user->id, 'role' => ParticipantRole::Peer]);
            $wasOnList = ! $peer->wasRecentlyCreated && $peer->excluded_at === null;
            $exclude = in_array($user->id, $excludedUserIds, true);

            $peer->update(['excluded_at' => $exclude ? ($peer->excluded_at ?? now()) : null]);

            if (! $exclude && ! $wasOnList && $peer->invited_at === null) {
                $added[] = $peer;
            }
        }

        return $added;
    }
}
