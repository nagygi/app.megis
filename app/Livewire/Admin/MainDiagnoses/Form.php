<?php

namespace App\Livewire\Admin\MainDiagnoses;

use App\Enums\MainDiagnosisStage;
use App\Enums\MainDiagnosisSubject;
use App\Enums\MembershipStatus;
use App\Enums\ParticipantRole;
use App\Exceptions\DiagnosisException;
use App\Exceptions\HeadcountLimitReachedException;
use App\Models\Diagnosis;
use App\Models\ExternalClient;
use App\Models\MainDiagnosis;
use App\Models\MainDiagnosisParticipant;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use App\Services\ExternalClients\ExternalClientMeasurementService;
use App\Services\MainDiagnoses\MainDiagnosisService;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * A1 · starting a main diagnosis (17 · 17.2); what the leader sees first (V1)
 * the admin checks with "Belépek a nevében". A team can have several leaders:
 * the team's "csapat vezető"-s, or the organization's leader, unless A1 picks
 * others. After the invitation only the time window, the peers and the quote
 * visibility change; leaders can be added and taken off, a person's replaced
 * with a confirmation, without an e-mail (17 · 17.7).
 */
class Form extends Component
{
    public ?MainDiagnosis $main = null;

    #[Url(as: 'szervezet')]
    public ?int $organization_id = null;

    public ?int $contact_admin_id = null;

    public string $subject = MainDiagnosisSubject::Team->value;

    public ?int $team_id = null;

    public bool $newTeam = false;

    public string $new_team_name = '';

    /**
     * Users of the organization A1 puts into the team on saving (17 · 17.2).
     *
     * @var list<int>
     */
    public array $addedMemberIds = [];

    /**
     * New users A1 adds to the organization and the team, without an e-mail
     * yet; "peer" is their tick among the peers.
     *
     * @var list<array{last_name: string, first_name: string, email: string, peer: bool}>
     */
    public array $newMembers = [];

    public string $memberSearch = '';

    /**
     * The leaders A1 picks from the organization: a team's can be several, a
     * person's diagnosis has one, the diagnosed user (17 · 17.2).
     *
     * @var list<int>
     */
    public array $leaderIds = [];

    /**
     * New users A1 adds to the organization as leaders of the team, without
     * an e-mail yet.
     *
     * @var list<array{last_name: string, first_name: string, email: string}>
     */
    public array $newLeaders = [];

    public string $leaderSearch = '';

    /**
     * Team members by user id: true while they are peers (17 · 17.2).
     *
     * @var array<int, bool>
     */
    public array $peers = [];

    /**
     * The organization's clients asked in the diagnosis (35 · 35.4).
     *
     * @var list<int|string>
     */
    public array $externalClientIds = [];

    public string $starts_on = '';

    public string $publishes_on = '';

    public bool $show_peer_quotes = true;

    public string $name = '';

    /**
     * The admin wrote the name: A1 stops building it from the team, the product and the start.
     */
    public bool $nameEdited = false;

    public bool $changingLeader = false;

    public ?int $replacementLeaderId = null;

    public function mount(?Diagnosis $diagnosis = null): void
    {
        if ($diagnosis?->exists) {
            Gate::authorize('update', $diagnosis);

            $main = $diagnosis->main;
            abort_if($main === null, 404);

            $this->main = $main;
            $this->organization_id = $diagnosis->organization_id;
            $this->contact_admin_id = $diagnosis->organization->contact_admin_id;
            $this->subject = $main->subject->value;
            $this->team_id = $diagnosis->team_id;
            $this->leaderIds = $main->leaderIds();
            $this->starts_on = (string) $main->starts_on?->toDateString();
            $this->publishes_on = $main->publishes_on->toDateString();
            $this->show_peer_quotes = $main->show_peer_quotes;
            $this->name = $diagnosis->name;
            $this->externalClientIds = $main->externalClients()->pluck('external_clients.id')->all();
            $this->peers = $main->participants()
                ->where('role', ParticipantRole::Peer)
                ->pluck('excluded_at', 'user_id')
                ->map(fn ($excludedAt) => $excludedAt === null)
                ->all();

            // Team members who joined since are peers too (17 · 17.2).
            if ($main->hasPeers() && $diagnosis->team !== null) {
                foreach (app(MainDiagnosisService::class)->teamPeerCandidates($diagnosis->team, $main->leaderIds()) as $candidate) {
                    $this->peers[$candidate->id] ??= true;
                }
            }

            return;
        }

        Gate::authorize('create', Diagnosis::class);

        $this->starts_on = today()->addWeek()->toDateString();

        if ($this->organization_id !== null) {
            $this->applyOrganizationDefaults();
        }
    }

    /**
     * Another organization: A1 opens again under it, so the header, the
     * breadcrumbs and the colour are the chosen organization's.
     */
    public function updatedOrganizationId(): void
    {
        $this->applyOrganizationDefaults();

        if ($this->main === null) {
            $this->redirectRoute('admin.main-diagnoses.create', array_filter(['szervezet' => $this->organization_id]), navigate: false);
        }
    }

    public function updatedSubject(): void
    {
        $this->reset(['team_id', 'leaderIds', 'newLeaders', 'leaderSearch', 'peers', 'addedMemberIds', 'newMembers', 'memberSearch']);
        $this->leaderIds = $this->defaultLeaderIds();
    }

    /**
     * Another team: who was added for the previous one is not carried over,
     * and the team's own "csapat vezető"-s lead it, if it has any (17 · 17.2).
     */
    public function updatedTeamId(): void
    {
        $this->reset(['addedMemberIds', 'newMembers', 'memberSearch']);
        $teamLeaderIds = $this->teamLeaderIds();

        if ($teamLeaderIds !== []) {
            $this->leaderIds = $teamLeaderIds;
        }

        $this->resetPeers();
    }

    public function updatedNewTeam(): void
    {
        $this->resetPeers();
    }

    /**
     * A user of the organization into the team, a peer unless taken off (17 · 17.2).
     */
    public function addMember(int $userId): void
    {
        if ($this->memberCandidates()->contains('user_id', $userId)) {
            $this->addedMemberIds[] = $userId;
            $this->peers[$userId] = true;
        }

        $this->memberSearch = '';
    }

    /**
     * Enter in the search: the first match of what is typed, even before the
     * debounced search has reached the server.
     */
    public function addFirstMember(string $search): void
    {
        $this->memberSearch = $search;
        $first = $this->memberCandidates($search)->first();

        if ($first !== null) {
            $this->addMember($first->user_id);
        }
    }

    public function removeMember(int $userId): void
    {
        $this->addedMemberIds = array_values(array_filter($this->addedMemberIds, fn ($id): bool => (int) $id !== $userId));
        unset($this->peers[$userId]);
    }

    public function addNewMember(): void
    {
        $this->newMembers[] = ['last_name' => '', 'first_name' => '', 'email' => '', 'peer' => true];
    }

    public function removeNewMember(int $index): void
    {
        unset($this->newMembers[$index]);
        $this->newMembers = array_values($this->newMembers);
        $this->resetValidation();
    }

    public function updatedLeaderIds(): void
    {
        $this->leaderIds = array_values(array_unique(array_map('intval', array_filter($this->leaderIds, fn ($id): bool => filled($id)))));
        $this->resetPeers();
    }

    /**
     * Another leader: into the list before saving; on a saved team's
     * diagnosis at once, without an e-mail (17 · 17.7).
     */
    public function addLeader(int $userId): void
    {
        $this->leaderSearch = '';

        if (! $this->leaderCandidates()->contains('user_id', $userId)) {
            return;
        }

        if ($this->main === null) {
            $this->leaderIds[] = $userId;
            $this->resetPeers();

            return;
        }

        Gate::authorize('update', $this->main->diagnosis);
        $user = User::query()->findOrFail($userId);

        try {
            app(MainDiagnosisService::class)->addLeader($this->main, $user);
        } catch (DiagnosisException $exception) {
            session()->flash('error', $exception->getMessage());

            return;
        }

        session()->flash('status', __('admin.main_diagnoses.leader_added', ['name' => $user->name]));
        $this->redirectRoute('admin.main-diagnoses.edit', $this->main->diagnosis, navigate: false);
    }

    /**
     * Enter in the leader search: the first match of what is typed.
     */
    public function addFirstLeader(string $search): void
    {
        $this->leaderSearch = $search;
        $first = $this->leaderCandidates($search)->first();

        if ($first !== null) {
            $this->addLeader($first->user_id);
        }
    }

    /**
     * A leader off the list; on a saved diagnosis one always stays, and the
     * one taken off becomes a peer while in the team (17 · 17.7).
     */
    public function removeLeader(int $userId): void
    {
        if ($this->main === null) {
            $this->leaderIds = array_values(array_filter($this->leaderIds, fn ($id): bool => (int) $id !== $userId));
            $this->resetPeers();

            return;
        }

        Gate::authorize('update', $this->main->diagnosis);
        $user = User::query()->findOrFail($userId);

        try {
            app(MainDiagnosisService::class)->removeLeader($this->main, $user);
        } catch (DiagnosisException $exception) {
            session()->flash('error', $exception->getMessage());

            return;
        }

        session()->flash('status', __('admin.main_diagnoses.leader_removed', ['name' => $user->name]));
        $this->redirectRoute('admin.main-diagnoses.edit', $this->main->diagnosis, navigate: false);
    }

    public function addNewLeader(): void
    {
        $this->newLeaders[] = ['last_name' => '', 'first_name' => '', 'email' => ''];
    }

    public function removeNewLeader(int $index): void
    {
        unset($this->newLeaders[$index]);
        $this->newLeaders = array_values($this->newLeaders);
        $this->resetValidation();
    }

    /**
     * Emptied, the name is built again.
     */
    public function updatedName(): void
    {
        $this->nameEdited = filled(trim($this->name));
    }

    public function resetName(): void
    {
        $this->nameEdited = false;
    }

    public function updatedStartsOn(): void
    {
        if ($this->main === null) {
            $this->publishes_on = $this->defaultPublishesOn();
        }
    }

    /**
     * "Mentés vázlatként": no e-mail goes out.
     */
    public function saveDraft(MainDiagnosisService $mainDiagnoses): void
    {
        $main = $this->createOrUpdate($mainDiagnoses);

        if ($main === null) {
            return;
        }

        // Only a draft still waits for its invitation; after it the settings are just saved.
        session()->flash('status', __($main->stage === MainDiagnosisStage::Draft ? 'admin.main_diagnoses.saved_draft' : 'admin.main_diagnoses.saved'));
        $this->redirectRoute('admin.diagnoses.show', $main->diagnosis, navigate: false);
    }

    /**
     * "Meghívó küldése": the leader gets the e-mail, the stage becomes "Meghívva".
     */
    public function sendInvitation(MainDiagnosisService $mainDiagnoses): void
    {
        $main = $this->createOrUpdate($mainDiagnoses);

        if ($main === null) {
            return;
        }

        try {
            $mainDiagnoses->invite($main->refresh(), auth('admin')->user());
        } catch (DiagnosisException $exception) {
            session()->flash('error', $exception->getMessage());
            $this->redirectRoute('admin.main-diagnoses.edit', $main->diagnosis, navigate: false);

            return;
        }

        session()->flash('status', __('admin.main_diagnoses.invited', ['name' => $main->refresh()->leaderNames()]));
        $this->redirectRoute('admin.diagnoses.show', $main->diagnosis, navigate: false);
    }

    public function changeLeader(MainDiagnosisService $mainDiagnoses): void
    {
        Gate::authorize('update', $this->main->diagnosis);

        $this->validate([
            'replacementLeaderId' => ['required', Rule::in($this->leaderOptions()->pluck('id')->reject(fn ($id) => in_array($id, $this->main->leaderIds(), true)))],
        ], attributes: ['replacementLeaderId' => __('admin.main_diagnoses.new_leader')]);

        try {
            $mainDiagnoses->changeLeader($this->main, User::query()->findOrFail($this->replacementLeaderId));
        } catch (DiagnosisException $exception) {
            session()->flash('error', $exception->getMessage());

            return;
        }

        session()->flash('status', __('admin.main_diagnoses.leader_changed'));
        $this->redirectRoute('admin.main-diagnoses.edit', $this->main->diagnosis, navigate: false);
    }

    public function cancelLeaderChange(): void
    {
        $this->reset(['changingLeader', 'replacementLeaderId']);
        $this->resetValidation('replacementLeaderId');
    }

    /**
     * The invitation of a leader added or put in later, sent when A1 decides (17 · 17.7).
     */
    public function inviteLeader(int $userId, MainDiagnosisService $mainDiagnoses): void
    {
        Gate::authorize('update', $this->main->diagnosis);

        $participant = $this->leadersAwaitingInvitation()->firstWhere('user_id', $userId);

        if ($participant === null) {
            return;
        }

        $mainDiagnoses->resendInvitation($participant->setRelation('mainDiagnosis', $this->main), auth('admin')->user());

        session()->flash('status', __('admin.main_diagnoses.invited', ['name' => $participant->user->name]));
        $this->redirectRoute('admin.main-diagnoses.edit', $this->main->diagnosis, navigate: false);
    }

    public function close(MainDiagnosisService $mainDiagnoses): void
    {
        Gate::authorize('update', $this->main->diagnosis);

        try {
            $mainDiagnoses->close($this->main, auth('admin')->user());
        } catch (DiagnosisException $exception) {
            session()->flash('error', $exception->getMessage());

            return;
        }

        session()->flash('status', __('admin.main_diagnoses.closed'));
        $this->redirectRoute('admin.diagnoses.show', $this->main->diagnosis, navigate: false);
    }

    public function render(MainDiagnosisService $mainDiagnoses): View
    {
        $organization = $this->organization();
        $product = $organization?->product;
        $subject = MainDiagnosisSubject::tryFrom($this->subject);
        $team = $this->selectedTeam();
        $leaders = $this->selectedLeaders();
        $leader = $leaders->first();
        $hasFlow = $this->main !== null || ($product?->hasDiagnosisFlow() ?? false);
        $productKey = $this->main?->product_key ?? $product?->key;
        $settings = $productKey === null ? null : config('diagnosis.products.'.$productKey);
        $hasPeers = $subject === MainDiagnosisSubject::Team && ($settings['has_peers'] ?? false);
        $title = $this->main ? __('admin.main_diagnoses.edit_title') : __('admin.main_diagnoses.create_title');

        // "{Csapat} · {Termék} · {kezdés}" follows the form until the admin writes their own (17 · 17.1).
        if ($this->main === null && ! $this->nameEdited) {
            $subjectName = $organization === null || $subject === null ? null
                : $mainDiagnoses->subjectName($organization, $subject, $this->newTeam ? $this->new_team_name : $team?->name, $leader);
            $this->name = $subjectName === null || $product === null ? ''
                : $mainDiagnoses->defaultName($subjectName, $product->name, filled($this->starts_on) ? rescue(fn () => CarbonImmutable::parse($this->starts_on), null, false) : null);
        }
        $organizationLeaderIds = $this->organizationLeaderIds();

        return view('livewire.admin.main-diagnoses.form', [
            'title' => $title,
            'organization' => $organization,
            'organizations' => Organization::query()->whereNull('deactivated_at')->orderBy('name')->get(['id', 'name', 'slug', 'type']),
            'admins' => User::query()->admins()->whereNull('deactivated_at')->orderBy('last_name')->orderBy('first_name')->get(),
            'productName' => $this->main?->product_name ?? $product?->name,
            'hasFlow' => $hasFlow,
            'settings' => $settings,
            'hasPeers' => $hasPeers,
            'teams' => $organization?->teams()->orderBy('name')->get(['id', 'name']) ?? collect(),
            'leaderOptions' => $this->leaderOptions(),
            'selectedLeaders' => $leaders,
            'leaderCandidates' => $this->leaderCandidates($this->leaderSearch),
            'hasLeaderCandidates' => $this->leaderCandidates()->isNotEmpty(),
            // A leader who is not the organization's only reads its values and brand (17 · 17.3); a new one never is.
            'nonOrganizationLeaderNames' => $this->main === null && $subject === MainDiagnosisSubject::Team
                ? $leaders->reject(fn (User $user) => $organizationLeaderIds->contains($user->id))->pluck('name')
                    ->concat(collect($this->newLeaders)->map(fn (array $row) => trim($row['last_name'].' '.$row['first_name']) ?: trim($row['email']))->filter())
                    ->values()
                : collect(),
            'replacementNotOrganizationLeader' => $this->replacementLeaderId !== null && ! $organizationLeaderIds->contains($this->replacementLeaderId),
            'leadersAwaitingInvitation' => $this->leadersAwaitingInvitation()->pluck('user_id'),
            'peerCandidates' => match (true) {
                ! $hasPeers => collect(),
                $this->main === null => $this->peerUsers(),
                default => $team === null ? collect() : $mainDiagnoses->teamPeerCandidates($team, $this->main->leaderIds()),
            },
            'teamMembers' => $this->main === null && $team !== null ? $team->users()->orderBy('last_name')->orderBy('first_name')->get() : collect(),
            'addedMembers' => User::query()->whereIn('id', $this->addedMemberIds)->orderBy('last_name')->orderBy('first_name')->get(),
            'memberCandidates' => $this->memberCandidates($this->memberSearch),
            'hasMemberCandidates' => $this->memberCandidates()->isNotEmpty(),
            'externalClients' => $this->externalClientOptions($organization),
            'blockers' => $this->blockers($organization, $subject, $leaders, $hasFlow, $mainDiagnoses),
            'readingStartsOn' => filled($this->publishes_on)
                ? rescue(fn () => today()->parse($this->publishes_on)->subDays((int) config('diagnosis.reading_offset_days'))->format('Y.m.d.'), null, false)
                : null,
            'schedule' => $this->schedule($hasPeers),
            'nameEdited' => $this->nameEdited,
            'canEditSettings' => $this->main === null || ! in_array($this->main->stage, [MainDiagnosisStage::Reading, MainDiagnosisStage::Published, MainDiagnosisStage::Closed], true),
            'isDraft' => $this->main === null || $this->main->stage === MainDiagnosisStage::Draft,
        ])->layout('layouts::admin')->title($title);
    }

    private function createOrUpdate(MainDiagnosisService $mainDiagnoses): ?MainDiagnosis
    {
        if ($this->main !== null) {
            Gate::authorize('update', $this->main->diagnosis);

            $validated = $this->validate($this->windowRules(), attributes: $this->attributeNames());
            $this->updateContact();

            try {
                $mainDiagnoses->update($this->main, [
                    'name' => $validated['name'] ?? null,
                    'starts_on' => $validated['starts_on'] ?? null,
                    'publishes_on' => $validated['publishes_on'],
                    'show_peer_quotes' => $this->show_peer_quotes,
                    'excluded_peer_ids' => $this->excludedPeerIds(),
                ]);
            } catch (DiagnosisException $exception) {
                session()->flash('error', $exception->getMessage());

                return null;
            }

            $this->syncExternalClients($this->main);

            return $this->main;
        }

        Gate::authorize('create', Diagnosis::class);

        $organization = $this->organization();

        $this->validate([
            'organization_id' => ['required', Rule::exists('organizations', 'id')->whereNull('deactivated_at')],
            'contact_admin_id' => ['nullable', Rule::exists('users', 'id')->whereNotNull('role')->whereNull('deactivated_at')],
            'subject' => ['required', Rule::in($organization?->isIndividual()
                ? [MainDiagnosisSubject::Individual->value]
                : [MainDiagnosisSubject::Team->value, MainDiagnosisSubject::Person->value])],
            'team_id' => [
                Rule::requiredIf($this->subject === MainDiagnosisSubject::Team->value && ! $this->newTeam),
                'nullable',
                Rule::exists('teams', 'id')->where('organization_id', $this->organization_id),
            ],
            'new_team_name' => [
                Rule::requiredIf($this->subject === MainDiagnosisSubject::Team->value && $this->newTeam),
                'nullable', 'string', 'max:255',
                Rule::unique('teams', 'name')->where('organization_id', $this->organization_id),
            ],
            'leaderIds' => ['array', ...($this->subject === MainDiagnosisSubject::Team->value ? [] : ['max:1'])],
            'leaderIds.0' => [Rule::requiredIf($this->subject !== MainDiagnosisSubject::Individual->value && $this->newLeaderRows() === [])],
            'leaderIds.*' => ['integer', Rule::in($this->leaderOptions()->pluck('id'))],
            'newLeaders' => ['array'],
            'newLeaders.*.last_name' => ['required', 'string', 'max:255'],
            'newLeaders.*.first_name' => ['required', 'string', 'max:255'],
            'newLeaders.*.email' => ['required', 'email', 'max:255', 'distinct:ignore_case', $this->notMemberYet()],
            'addedMemberIds' => ['array'],
            'addedMemberIds.*' => ['integer', Rule::in($this->leaderOptions()->pluck('id'))],
            'newMembers' => ['array'],
            'newMembers.*.last_name' => ['nullable', 'string', 'max:255'],
            'newMembers.*.first_name' => ['nullable', 'string', 'max:255'],
            'newMembers.*.email' => ['required', 'email', 'max:255', 'distinct:ignore_case', $this->notMemberYet(), $this->notTheNewLeader()],
            ...$this->windowRules(),
        ], [
            'newMembers.*.email.distinct' => __('admin.main_diagnoses.member_email_twice'),
            'newLeaders.*.email.distinct' => __('admin.main_diagnoses.member_email_twice'),
            'leaderIds.0.required' => __('admin.main_diagnoses.leaders_required'),
        ], $this->attributeNames());

        if (! ($organization->product?->hasDiagnosisFlow() ?? false)) {
            $this->addError('organization_id', __('admin.main_diagnoses.no_flow'));

            return null;
        }

        $this->updateContact();

        try {
            $main = $mainDiagnoses->create([
                'organization_id' => $organization->id,
                'subject' => $this->subject,
                'team_id' => $this->newTeam ? null : $this->team_id,
                'new_team_name' => $this->newTeam ? $this->new_team_name : null,
                'member_ids' => array_values(array_map('intval', $this->addedMemberIds)),
                'new_members' => array_map(fn (array $member): array => [
                    'first_name' => trim($member['first_name']),
                    'last_name' => trim($member['last_name']),
                    'email' => trim($member['email']),
                    'peer' => (bool) $member['peer'],
                ], $this->newMembers),
                'leader_ids' => array_values(array_map('intval', $this->leaderIds)),
                'new_leaders' => array_map(fn (array $leader): array => [
                    'first_name' => trim($leader['first_name']),
                    'last_name' => trim($leader['last_name']),
                    'email' => trim($leader['email']),
                ], $this->newLeaderRows()),
                'excluded_peer_ids' => $this->excludedPeerIds(),
                'starts_on' => filled($this->starts_on) ? $this->starts_on : null,
                'publishes_on' => $this->publishes_on,
                'show_peer_quotes' => $this->show_peer_quotes,
                // The offered name is built again from what is saved, so a field the last render missed still counts.
                'name' => $this->nameEdited ? $this->name : null,
            ], auth('admin')->user());
            $this->syncExternalClients($main);

            return $main;
        } catch (HeadcountLimitReachedException) {
            $this->addError($this->newMembers !== [] ? 'newMembers' : 'newLeaders', __('admin.main_diagnoses.headcount_full'));
        } catch (DiagnosisException $exception) {
            $this->addError('organization_id', $exception->getMessage());
        }

        return null;
    }

    /**
     * How the time splits up to publishing, under the dates: the leader until
     * the deadline, then the peers (or the materials) until the reading, then
     * the reading. From the invitation, or from today before it. Null while a
     * date is missing or does not parse.
     *
     * @return list<array{key: string, days: int, until: string}>|null
     */
    private function schedule(bool $hasPeers): ?array
    {
        $publishes = filled($this->publishes_on) ? rescue(fn () => CarbonImmutable::parse($this->publishes_on)->startOfDay(), null, false) : null;

        if ($publishes === null) {
            return null;
        }

        $from = CarbonImmutable::parse($this->main?->invited_at ?? today())->startOfDay();
        $reading = $publishes->subDays((int) config('diagnosis.reading_offset_days'));
        $starts = filled($this->starts_on) ? rescue(fn () => CarbonImmutable::parse($this->starts_on)->startOfDay(), null, false) : null;
        $days = fn (CarbonImmutable $start, CarbonImmutable $end) => max(0, (int) $start->diffInDays($end, false));
        $segments = [];

        if ($starts !== null && $starts->gt($from) && $starts->lt($reading)) {
            $segments[] = ['key' => 'leader', 'days' => $days($from, $starts), 'until' => $starts->format('Y.m.d')];
            $segments[] = ['key' => $hasPeers ? 'peers' : 'materials', 'days' => $days($starts, $reading), 'until' => $reading->format('Y.m.d')];
        } else {
            $segments[] = ['key' => 'filling', 'days' => $days($from, $reading), 'until' => $reading->format('Y.m.d')];
        }

        $segments[] = ['key' => 'reading', 'days' => $days($reading, $publishes), 'until' => $publishes->format('Y.m.d')];

        return $segments;
    }

    /**
     * The publishing day is today or later. Until the leader starts the
     * diagnosis it is not before their deadline (the deadline itself is
     * fine); once it runs the deadline binds nothing (MEGIS-7, as on Futás).
     *
     * @return array<string, mixed>
     */
    private function windowRules(): array
    {
        $deadlineBinds = filled($this->starts_on) && ($this->main?->stage->isBeforeRunning() ?? true);

        return [
            'name' => ['nullable', 'string', 'max:255'],
            'starts_on' => ['nullable', 'date'],
            'publishes_on' => ['required', 'date', 'after_or_equal:today', ...($deadlineBinds ? ['after_or_equal:starts_on'] : [])],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function attributeNames(): array
    {
        return [
            'organization_id' => __('admin.main_diagnoses.organization'),
            'contact_admin_id' => __('admin.main_diagnoses.contact'),
            'subject' => __('admin.main_diagnoses.subject'),
            'team_id' => __('admin.main_diagnoses.team'),
            'new_team_name' => __('admin.main_diagnoses.new_team'),
            'leaderIds' => __('admin.main_diagnoses.leaders'),
            'leaderIds.*' => __('admin.main_diagnoses.leader'),
            'newLeaders.*.last_name' => __('admin.members.last_name'),
            'newLeaders.*.first_name' => __('admin.members.first_name'),
            'newLeaders.*.email' => __('admin.members.email'),
            'newMembers.*.last_name' => __('admin.members.last_name'),
            'newMembers.*.first_name' => __('admin.members.first_name'),
            'newMembers.*.email' => __('admin.members.email'),
            'name' => __('admin.main_diagnoses.name'),
            'starts_on' => __('admin.main_diagnoses.starts_on'),
            'publishes_on' => __('admin.main_diagnoses.publishes_on'),
        ];
    }

    /**
     * The contact person is the organization's (02 · 2.3, 19); A1 can set it.
     */
    private function updateContact(): void
    {
        $organization = $this->organization();

        if ($organization !== null && $organization->contact_admin_id !== $this->contact_admin_id) {
            Gate::authorize('update', $organization);
            $organization->update(['contact_admin_id' => $this->contact_admin_id]);
        }
    }

    private function notMemberYet(): Closure
    {
        return function (string $attribute, mixed $email, Closure $fail): void {
            $exists = Membership::query()
                ->where('organization_id', $this->organization_id)
                ->whereHas('user', fn ($query) => $query->where('email', Str::lower(trim((string) $email))))
                ->exists();

            if ($exists) {
                $fail(__('admin.main_diagnoses.leader_already_member'));
            }
        };
    }

    /**
     * A new team member is not one of the new leaders written above.
     */
    private function notTheNewLeader(): Closure
    {
        return function (string $attribute, mixed $email, Closure $fail): void {
            $leaderEmails = collect($this->newLeaderRows())->map(fn (array $leader) => Str::lower(trim($leader['email'])));

            if ($leaderEmails->contains(Str::lower(trim((string) $email)))) {
                $fail(__('admin.main_diagnoses.member_email_twice'));
            }
        };
    }

    /**
     * The new leaders written on A1: only a team's new diagnosis has them.
     *
     * @return list<array{last_name: string, first_name: string, email: string}>
     */
    private function newLeaderRows(): array
    {
        return $this->main === null && $this->subject === MainDiagnosisSubject::Team->value ? $this->newLeaders : [];
    }

    /**
     * Who can still be added as a leader: a user of the organization who is
     * not inactive and not a leader yet, matching the search.
     *
     * @return Collection<int, Membership>
     */
    private function leaderCandidates(string $search = ''): Collection
    {
        if ($this->organization_id === null || $this->subject !== MainDiagnosisSubject::Team->value) {
            return collect();
        }

        $taken = $this->main?->leaderIds() ?? array_map('intval', $this->leaderIds);
        $term = Str::lower(trim($search));

        return Membership::query()
            ->where('organization_id', $this->organization_id)
            ->where('status', '!=', MembershipStatus::Inactive)
            ->whereNotIn('user_id', $taken)
            ->with('user')
            ->get()
            ->filter(fn (Membership $membership) => $term === '' || Str::contains(Str::lower($membership->user->name.' '.$membership->user->email), $term))
            ->sortBy(fn (Membership $membership) => $membership->user->name, SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * The team's "csapat vezető"-s who are not inactive (02 · 2.6).
     *
     * @return list<int>
     */
    private function teamLeaderIds(): array
    {
        $team = $this->selectedTeam();

        if ($team === null) {
            return [];
        }

        return $team->users()
            ->wherePivot('is_leader', true)
            ->whereHas('memberships', fn ($query) => $query
                ->where('organization_id', $team->organization_id)
                ->where('status', '!=', MembershipStatus::Inactive))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->pluck('users.id')
            ->all();
    }

    /**
     * Users of the organization who can lead: not inactive (02).
     *
     * @return Collection<int, User>
     */
    private function leaderOptions(): Collection
    {
        if ($this->organization_id === null) {
            return collect();
        }

        return User::query()
            ->whereHas('memberships', fn ($query) => $query
                ->where('organization_id', $this->organization_id)
                ->where('status', '!=', MembershipStatus::Inactive))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    /**
     * Users with the "szervezet vezetője" tag who are not inactive (02).
     *
     * @return Collection<int, int>
     */
    private function organizationLeaderIds(): Collection
    {
        if ($this->organization_id === null) {
            return collect();
        }

        return Membership::query()
            ->where('organization_id', $this->organization_id)
            ->where('status', '!=', MembershipStatus::Inactive)
            ->where('is_organization_leader', true)
            ->pluck('user_id');
    }

    /**
     * A team's leader is the organization's leader until A1 picks a team with
     * its own leaders, or someone else (17 · 17.2).
     *
     * @return list<int>
     */
    private function defaultLeaderIds(): array
    {
        if ($this->subject !== MainDiagnosisSubject::Team->value || $this->organization()?->isIndividual()) {
            return [];
        }

        $organizationLeaderIds = $this->organizationLeaderIds();
        $leader = $this->leaderOptions()->first(fn (User $user) => $organizationLeaderIds->contains($user->id));

        return $leader === null ? [] : [$leader->id];
    }

    /**
     * A leader added later gets no e-mail; their invitation waits for A1
     * (17 · 17.7). A draft's leaders are invited by "Elküldöm a meghívót".
     *
     * @return Collection<int, MainDiagnosisParticipant>
     */
    private function leadersAwaitingInvitation(): Collection
    {
        if ($this->main === null || ! $this->main->acceptsInput()) {
            return collect();
        }

        return $this->main->leaderParticipants()->whereNull('invited_at')->with('user')->get();
    }

    /**
     * The chosen leaders in their order; a private person's is its only user.
     *
     * @return Collection<int, User>
     */
    private function selectedLeaders(): Collection
    {
        $organization = $this->organization();

        if ($organization?->isIndividual()) {
            return collect([$organization->users()->first()])->filter()->values();
        }

        $ids = array_map('intval', $this->leaderIds);

        return User::query()->whereIn('id', $ids)->get()
            ->sortBy(fn (User $user) => array_search($user->id, $ids, true))
            ->values();
    }

    private function organization(): ?Organization
    {
        return $this->organization_id === null ? null : Organization::query()->with('product')->find($this->organization_id);
    }

    /**
     * The chosen team of the organization; none while A1 makes a new one.
     */
    private function selectedTeam(): ?Team
    {
        if ($this->newTeam || $this->team_id === null || $this->organization_id === null) {
            return null;
        }

        return Team::query()->where('organization_id', $this->organization_id)->find($this->team_id);
    }

    /**
     * Who A1 can still put into the team: a user of the organization who is
     * not inactive, not in the team yet and not one of its leaders, matching
     * the search by name or e-mail.
     *
     * @return Collection<int, Membership>
     */
    private function memberCandidates(string $search = ''): Collection
    {
        if ($this->main !== null || $this->organization_id === null || $this->subject !== MainDiagnosisSubject::Team->value) {
            return collect();
        }

        $taken = ($this->selectedTeam()?->users()->pluck('users.id') ?? collect())
            ->merge(array_map('intval', $this->addedMemberIds))
            ->merge(array_map('intval', $this->leaderIds));
        $term = Str::lower(trim($search));

        return Membership::query()
            ->where('organization_id', $this->organization_id)
            ->where('status', '!=', MembershipStatus::Inactive)
            ->whereNotIn('user_id', $taken->all())
            ->with('user')
            ->get()
            ->filter(fn (Membership $membership) => $term === '' || Str::contains(Str::lower($membership->user->name.' '.$membership->user->email), $term))
            ->sortBy(fn (Membership $membership) => $membership->user->name, SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * The peers before saving: the team's users and those A1 adds, without
     * the leaders (17 · 17.2). The new users are ticked on their own rows.
     *
     * @return Collection<int, User>
     */
    private function peerUsers(): Collection
    {
        $team = $this->selectedTeam();
        $leaderIds = array_map('intval', $this->leaderIds);
        $teamUsers = $team === null ? collect() : app(MainDiagnosisService::class)->teamPeerCandidates($team, $leaderIds);
        $added = User::query()
            ->whereIn('id', $this->addedMemberIds)
            ->whereNotIn('id', $leaderIds)
            ->get();

        return $teamUsers->concat($added)
            ->unique('id')
            ->sortBy(fn (User $user) => $user->name, SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * @return list<int>
     */
    private function excludedPeerIds(): array
    {
        return array_values(array_map('intval', array_keys(array_filter($this->peers, fn ($included) => ! $included))));
    }

    /**
     * Every team member but the leader is a peer until A1 takes them off
     * (17 · 17.2); a tick A1 already set stays.
     */
    private function resetPeers(): void
    {
        if ($this->main !== null) {
            return;
        }

        $this->peers = $this->peerUsers()
            ->mapWithKeys(fn (User $user) => [$user->id => $this->peers[$user->id] ?? true])
            ->all();
    }

    /**
     * What a new organization brings to A1: its contact, the subject its type
     * allows, the publishing day of its product and its leader.
     */
    private function applyOrganizationDefaults(): void
    {
        $organization = $this->organization();

        $this->reset(['team_id', 'leaderIds', 'newLeaders', 'leaderSearch', 'peers', 'newTeam', 'new_team_name', 'addedMemberIds', 'newMembers', 'memberSearch']);
        // Every active client is asked by default (35 · 35.4).
        $this->externalClientIds = app(ExternalClientMeasurementService::class)->selectableClients($organization)->pluck('id')->all();
        $this->contact_admin_id = $organization?->contact_admin_id;
        $this->subject = $organization?->isIndividual() ? MainDiagnosisSubject::Individual->value : MainDiagnosisSubject::Team->value;
        $this->publishes_on = $this->defaultPublishesOn();
        $this->leaderIds = $this->defaultLeaderIds();
    }

    /**
     * The active clients, and those already in the diagnosis even if deactivated since.
     *
     * @return Collection<int, ExternalClient>
     */
    private function externalClientOptions(?Organization $organization): Collection
    {
        $attached = $this->main?->externalClients()->get() ?? collect();

        return app(ExternalClientMeasurementService::class)->selectableClients($organization)
            ->concat($attached)
            ->unique('id')
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    private function syncExternalClients(MainDiagnosis $main): void
    {
        app(ExternalClientMeasurementService::class)->syncClients($main->refresh(), array_map('intval', $this->externalClientIds), auth('admin')->user());
    }

    private function defaultPublishesOn(): string
    {
        $days = config('diagnosis.products.'.($this->organization()?->product?->key ?? '').'.days', 42);
        $start = filled($this->starts_on) ? rescue(fn () => today()->parse($this->starts_on), today(), false) : today();

        return $start->addDays((int) $days)->toDateString();
    }

    /**
     * Why "Meghívó küldése" is greyed out (17 · 17.2).
     *
     * @param  Collection<int, User>  $leaders
     * @return list<string>
     */
    private function blockers(?Organization $organization, ?MainDiagnosisSubject $subject, Collection $leaders, bool $hasFlow, MainDiagnosisService $mainDiagnoses): array
    {
        if ($this->main !== null) {
            return $this->main->stage === MainDiagnosisStage::Draft ? $mainDiagnoses->invitationBlockers($this->main) : [];
        }

        if ($organization === null) {
            return [];
        }

        $blockers = [];

        if (! $hasFlow) {
            $blockers[] = __('admin.main_diagnoses.no_flow');
        }

        if ($this->contact_admin_id === null) {
            $blockers[] = __('admin.main_diagnoses.blocker_contact');
        }

        if ($subject !== MainDiagnosisSubject::Individual
            && ! $leaders->contains(fn (User $leader) => $mainDiagnoses->isOrganizationLeader($organization, $leader))
            && ($organization->valueSet()->first()?->items()->count() ?? 0) === 0) {
            $blockers[] = __('admin.main_diagnoses.blocker_values');
        }

        return $blockers;
    }
}
