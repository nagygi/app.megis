{{-- Futás (A2, 19 · 19.3–19.5): numbers and states, never answers. --}}
@php
    $start = ($main->starts_on ?? $main->invited_at ?? $main->created_at)->copy()->startOfDay();
    $span = max(1, $start->diffInDays($main->publishes_on));
    $position = fn ($date) => max(0, min(100, round($start->diffInDays($date, false) / $span * 100)));
@endphp

<div class="flex flex-col gap-6">
    <x-admin.main-diagnosis-tabs :diagnosis="$diagnosis" />

    <div class="flex flex-col gap-6">
        <x-ui.flash />

        {{-- The threshold (19 · 19.4): a decision waiting for the admin, so a warning note that stays a labelled region. --}}
        @if ($thresholdAtRisk)
            <x-ui.notice tone="warning" role="region" aria-labelledby="threshold-title">
                <div class="flex flex-col gap-3">
                    <h2 id="threshold-title" class="text-lg font-semibold">{{ __('admin.run.threshold.title') }}</h2>
                    <p>{{ __('admin.run.threshold.text', ['answered' => $main->calculation['peers_answered'] ?? 0, 'missing' => $missingPeers]) }}</p>
                    @if ($composingThreshold)
                        <form wire:submit="sendThreshold" class="flex flex-col gap-3">
                            <x-form.input name="thresholdSubject" wire:model="thresholdSubject" :label="__('admin.run.threshold.subject')" required />
                            <x-form.textarea name="thresholdBody" wire:model="thresholdBody" :label="__('admin.run.threshold.body')" rows="4" required />
                            <div class="flex flex-wrap gap-2">
                                <x-ui.button type="submit" size="sm" icon="mail">{{ __('admin.run.threshold.send') }}</x-ui.button>
                                <x-ui.button tone="outline" size="sm" wire:click="$set('composingThreshold', false)">{{ __('admin.common.cancel') }}</x-ui.button>
                            </div>
                        </form>
                    @else
                        <div class="flex flex-wrap gap-2">
                            <x-ui.button size="sm" wire:click="composeThreshold">{{ __('admin.run.threshold.notify') }}</x-ui.button>
                            <x-ui.button tone="outline" size="sm" wire:click="snoozeThreshold">{{ __('admin.run.threshold.wait') }}</x-ui.button>
                            <x-ui.button tone="outline" size="sm" wire:click="overrideThreshold" wire:confirm="{{ __('admin.run.threshold.confirm_without') }}">{{ __('admin.run.threshold.without') }}</x-ui.button>
                        </div>
                    @endif
                </div>
            </x-ui.notice>
        @elseif ($thresholdOverridable)
            <x-ui.notice tone="warning" role="region" aria-labelledby="threshold-title">
                <div class="flex flex-col gap-3">
                    <h2 id="threshold-title" class="text-lg font-semibold">{{ __('admin.run.threshold.below_title') }}</h2>
                    <p>{{ __('admin.run.threshold.below_text', ['answered' => $main->calculation['peers_answered'] ?? 0, 'missing' => $missingPeers]) }}</p>
                    <x-ui.button tone="outline" size="sm" class="self-start" wire:click="overrideThreshold" wire:confirm="{{ __('admin.run.threshold.confirm_without') }}">{{ __('admin.run.threshold.without') }}</x-ui.button>
                </div>
            </x-ui.notice>
        @endif

        @if ($main->threshold_overridden_at)
            <x-ui.notice>
                {{ __('admin.run.threshold.overridden', ['name' => $thresholdOverrider?->name ?? '–', 'date' => $main->threshold_overridden_at->format('Y.m.d. H:i')]) }}
                @if ($isOpen)
                    <x-slot:action>
                        <x-ui.button
                            tone="danger"
                            size="sm"
                            wire:click="revokeThresholdOverride"
                            wire:confirm="{{ __('admin.run.threshold.confirm_revoke') }}"
                            data-confirm-tone="danger"
                            :data-confirm-label="__('admin.run.threshold.revoke')"
                        >{{ __('admin.run.threshold.revoke') }}</x-ui.button>
                    </x-slot:action>
                @endif
            </x-ui.notice>
        @elseif ($main->threshold_snoozed_until && $main->threshold_snoozed_until->isFuture())
            <x-ui.notice>{{ __('admin.run.threshold.snoozed', ['date' => $main->threshold_snoozed_until->format('Y.m.d.')]) }}</x-ui.notice>
        @endif

        {{-- Starting the reading is the page's main action (dark lg, like Publikálom on the next tab): on top, with what is ready for it. --}}
        @if ($main->stage === \App\Enums\MainDiagnosisStage::Running)
            @php
                $readingOn = $main->readingStartsOn();
                $peersReady = $thresholdMet || $main->threshold_overridden_at !== null;
                $readiness = array_values(array_filter([
                    ['state' => 'done', 'text' => __('admin.run.ready.leader', ['date' => $main->running_at?->format('Y.m.d.') ?? '–'])],
                    $main->hasPeers() ? [
                        'state' => $peersReady ? 'done' : 'now',
                        'text' => __($main->threshold_overridden_at && ! $thresholdMet ? 'admin.run.ready.peers_overridden' : 'admin.run.ready.peers', ['answered' => $peerCounts['answered'], 'total' => $peerStates->count(), 'threshold' => \App\Services\Diagnoses\ThresholdPolicy::PEERS]),
                    ] : null,
                    $processingCount > 0
                        ? ['state' => 'now', 'text' => __('admin.run.ready.processing', ['count' => $processingCount])]
                        : ['state' => 'done', 'text' => __('admin.run.ready.processed')],
                    $readingOn->lte(today())
                        ? ['state' => 'done', 'text' => __('admin.run.ready.date_reached', ['date' => $readingOn->format('Y.m.d.')])]
                        : ['state' => 'later', 'text' => __('admin.run.ready.date', ['date' => $readingOn->format('Y.m.d.'), 'days' => (int) today()->diffInDays($readingOn)])],
                ]));
            @endphp
            <x-ui.card as="section" id="start-reading" class="flex scroll-mt-4 flex-col gap-4" aria-labelledby="start-reading-title">
                <x-ui.section-header id="start-reading-title" :title="__('admin.run.start_reading_title')" :description="__('admin.run.start_reading_intro')" />
                <ul class="flex flex-col gap-2">
                    @foreach ($readiness as $item)
                        <li class="flex items-center gap-3 text-sm">
                            <x-diagnosis.state-mark :state="$item['state']" />
                            <span>{{ $item['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
                <div>
                    @if ($processingCount > 0)
                        <x-ui.button size="lg" wire:click="startReading" wire:confirm="{{ __('admin.run.confirm_reading', ['count' => $processingCount]) }}">{{ __('admin.run.start_reading') }}</x-ui.button>
                    @elseif ($thresholdOverridable)
                        <x-ui.button size="lg" wire:click="startReading" wire:confirm="{{ __('admin.run.confirm_reading_below_threshold', ['count' => $missingPeers]) }}">{{ __('admin.run.start_reading') }}</x-ui.button>
                    @else
                        <x-ui.button size="lg" wire:click="startReading" wire:confirm="{{ __('admin.run.confirm_reading_plain') }}">{{ __('admin.run.start_reading') }}</x-ui.button>
                    @endif
                </div>
            </x-ui.card>
        @endif

        {{-- Ütemezés (19 · 19.3) --}}
        <x-ui.card as="section" bordered class="flex flex-col gap-3" aria-labelledby="window-title">
            <h2 id="window-title" class="text-lg font-semibold">{{ __('admin.run.window') }}</h2>
            <div class="relative h-3 rounded-pill bg-grey-200" role="img" aria-label="{{ __('admin.run.window_label', ['from' => $start->format('Y.m.d.'), 'to' => $main->publishes_on->format('Y.m.d.'), 'today' => today()->format('Y.m.d.')]) }}">
                <div class="absolute inset-y-0 left-0 rounded-pill bg-green-muted" style="width: {{ $position(today()) }}%"></div>
                <div class="absolute inset-y-[-4px] w-0.5 bg-coral-dark" style="left: {{ $position($main->readingStartsOn()) }}%" title="{{ __('admin.main_diagnoses.reading_short', ['date' => $main->readingStartsOn()->format('Y.m.d.')]) }}"></div>
            </div>
            <div class="grid grid-cols-3 gap-2 text-sm">
                <p class="flex flex-col"><span class="text-grey-700">{{ $main->starts_on ? __('admin.main_diagnoses.starts_on') : __('admin.run.window_invited') }}</span><span class="font-medium">{{ $start->format('Y.m.d.') }}</span></p>
                <p class="flex flex-col text-center"><span class="text-grey-700">{{ __('admin.run.window_reading') }}</span><span class="font-medium">{{ $main->readingStartsOn()->format('Y.m.d.') }}</span></p>
                <p class="flex flex-col text-right"><span class="text-grey-700">{{ __('admin.run.window_publish') }}</span><span class="font-medium">{{ $main->publishes_on->format('Y.m.d.') }}</span></p>
            </div>
            <p class="text-sm text-grey-700">{{ __('admin.run.window_today', ['date' => today()->format('Y.m.d.')]) }}</p>
            @if ($isOpen)
                <x-form.inline as="form" wire:submit="changePublishDate" class="max-w-xl">
                    <x-form.input name="publishesOn" type="date" wire:model="publishesOn" :label="__('admin.main_diagnoses.publishes_on')" :help="__('admin.run.window_help')" :info="__('admin.main_diagnoses.publishes_on_info')" />
                    <x-slot:actions>
                        <x-ui.button type="submit" size="sm">{{ __('admin.common.save') }}</x-ui.button>
                    </x-slot:actions>
                </x-form.inline>
            @endif
        </x-ui.card>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- A vezető(k): one card each; the first carries the #leader anchor of the guide (17 · 17.2). --}}
            @foreach ($leaderCards as $card)
                <x-ui.card as="section" bordered :id="$loop->first ? 'leader' : 'leader-'.$card['user']->id" class="flex scroll-mt-4 flex-col gap-3" aria-labelledby="leader-title-{{ $card['user']->id }}" wire:key="leader-card-{{ $card['user']->id }}">
                    <h2 id="leader-title-{{ $card['user']->id }}" class="text-lg font-semibold">{{ __('admin.run.leader') }} · <x-admin.user-link :user="$card['user']" /></h2>
                    @php($current = $card['steps']->firstMissing())
                    <ol class="flex flex-col gap-1.5 text-sm">
                        @foreach ($card['steps']->steps as $state)
                            <li class="flex items-center gap-3">
                                <x-diagnosis.state-mark :state="$state->done ? 'done' : ($current?->step === $state->step ? 'now' : 'later')" />
                                <span @class(['font-semibold' => $current?->step === $state->step])>{{ $state->step->label() }}</span>
                            </li>
                        @endforeach
                    </ol>
                    <p class="text-sm text-grey-700">
                        {{ __('admin.run.last_login', ['date' => $card['user']->last_login_at?->format('Y.m.d. H:i') ?? '–']) }}
                        · {{ __('admin.run.situations', ['count' => $card['situations']]) }}
                    </p>
                    @if ($card['canRemind'])
                        <x-ui.button tone="outline" size="sm" icon="mail" class="self-start" wire:click="remindLeader({{ $card['user']->id }})">{{ __('admin.run.remind_leader') }}</x-ui.button>
                    @endif
                </x-ui.card>
            @endforeach

            {{-- Several leaders agree on the organization values and the brand base before the start (08 · 8.6). --}}
            @if ($consensus !== [])
                <x-ui.card as="section" bordered class="flex flex-col gap-2" aria-labelledby="consensus-title">
                    <h2 id="consensus-title" class="text-lg font-semibold">{{ __('diagnosis.consensus.title') }}</h2>
                    @foreach ($consensus as $stepKey => $rows)
                        <p class="text-sm">
                            <span class="font-semibold">{{ \App\Enums\DiagnosisStep::from($stepKey)->label() }}:</span>
                            {{ collect($rows)->map(fn (array $row) => $row['user']->name.' · '.__($row['approved'] ? 'diagnosis.consensus.approved' : 'diagnosis.consensus.pending'))->implode(', ') }}
                        </p>
                    @endforeach
                </x-ui.card>
            @endif

            {{-- Társak (Teljes, csapat) --}}
            @if ($main->hasPeers())
                <x-ui.card as="section" bordered class="flex flex-col gap-3" aria-labelledby="peers-title">
                    <h2 id="peers-title" class="text-lg font-semibold">{{ __('admin.run.peers') }}</h2>
                    <p class="text-sm">
                        @foreach ($peerCounts as $state => $count)
                            <span class="mr-3">{{ __('admin.run.peer_states.'.$state) }}: <strong>{{ $count }}</strong></span>
                        @endforeach
                    </p>
                    @if ($missingPeers > 0)
                        <x-ui.notice tone="warning">{{ __('admin.run.threshold_missing', ['count' => $missingPeers]) }}</x-ui.notice>
                    @endif
                    <details open class="group text-sm">
                        <summary class="inline-flex min-h-10 cursor-pointer list-none items-center gap-1 font-semibold [&::-webkit-details-marker]:hidden">
                            {{ __('admin.run.by_name') }}
                            <x-megis.icon name="chevron-down" class="transition-transform duration-200 group-open:rotate-180" />
                        </summary>
                        <ul class="flex flex-col gap-1">
                            @foreach ($peerStates as $entry)
                                <li class="flex justify-between gap-3">
                                    <x-admin.user-link :user="$entry['peer']->user" />
                                    <span>{{ __('admin.run.peer_states.'.$entry['state']) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </details>
                    @if ($peersToRemind > 0)
                        <x-ui.button tone="outline" size="sm" icon="mail" class="self-start" wire:click="remindPeers">{{ __('admin.run.remind_peers', ['count' => $peersToRemind]) }}</x-ui.button>
                    @endif
                </x-ui.card>
            @endif

            {{-- Folyamatok --}}
            <x-ui.card as="section" bordered class="flex flex-col gap-2" aria-labelledby="processes-title">
                <h2 id="processes-title" class="text-lg font-semibold">{{ __('admin.run.processes') }}</h2>
                <p class="text-sm">
                    @foreach ($processCounts as $key => $count)
                        <span class="mr-3">{{ __('admin.run.process_counts.'.$key) }}: <strong>{{ $count }}</strong></span>
                    @endforeach
                </p>
                <x-ui.button tone="ghost" size="sm" class="-ml-1.5 self-start" :href="route('admin.organizations.processes', $diagnosis->organization)">{{ __('admin.organizations.tabs.processes') }}</x-ui.button>
            </x-ui.card>

            {{-- Anyagok --}}
            <x-ui.card as="section" bordered class="flex flex-col gap-2" aria-labelledby="materials-title">
                <h2 id="materials-title" class="text-lg font-semibold">{{ __('admin.run.materials') }}</h2>
                <p class="text-sm">
                    @foreach ($materialCounts as $key => $count)
                        <span @class(['mr-3', 'font-semibold text-coral-ink' => in_array($key, ['failed', 'unclassified'], true) && $count > 0])>{{ __('admin.run.material_counts.'.$key) }}: <strong>{{ $count }}</strong></span>
                    @endforeach
                </p>
                <x-ui.button tone="ghost" size="sm" class="-ml-1.5 self-start" :href="route('admin.inbox.index')">{{ __('admin.nav.inbox') }}</x-ui.button>
            </x-ui.card>

            {{-- Ügyfélmérés (35 · 35.8) --}}
            @if ($externalClientStates !== null)
                <x-ui.card as="section" bordered class="flex flex-col gap-2" aria-labelledby="external-clients-title">
                    <h2 id="external-clients-title" class="text-lg font-semibold">{{ __('admin.main_diagnoses.tabs.external_clients') }}</h2>
                    <p class="text-sm">{{ __('admin.external_clients.run_count', ['answered' => collect($externalClientStates)->filter(fn ($state) => $state === 'submitted')->count(), 'total' => count($externalClientStates)]) }}</p>
                    <x-ui.button tone="ghost" size="sm" class="-ml-1.5 self-start" :href="route('admin.main-diagnoses.external-clients', $diagnosis)">{{ __('admin.main_diagnoses.tabs.external_clients') }}</x-ui.button>
                </x-ui.card>
            @endif

            {{-- Naptár --}}
            <x-ui.card as="section" bordered class="flex flex-col gap-2" aria-labelledby="calendar-title">
                <h2 id="calendar-title" class="text-lg font-semibold">{{ __('admin.processes.calendar') }}</h2>
                @forelse ($connections as $connection)
                    <p class="text-sm">
                        {{ $connection->providerLabel() }} · <x-admin.user-link :user="$connection->user" /> · {{ __('calendar.statuses.'.$connection->status) }}
                        @if ($connection->metadata_expires_at)
                            · {{ __('calendar.profile.metadata_until', ['date' => $connection->metadata_expires_at->format('Y.m.d.')]) }}
                        @endif
                    </p>
                @empty
                    <p class="text-sm text-grey-700">{{ __('admin.processes.no_calendar') }}</p>
                @endforelse
            </x-ui.card>
        </div>

        {{-- Beszélgetések a mégissel (19 · 19.5) --}}
        <x-ui.card as="section" bordered class="flex flex-col gap-3" aria-labelledby="conversations-title">
            <h2 id="conversations-title" class="text-lg font-semibold">{{ __('admin.run.conversations.title') }}</h2>
            @if ($conversations->isEmpty())
                <p class="text-sm text-grey-700">{{ __('admin.run.conversations.empty') }}</p>
            @else
                <p class="text-sm">{{ __('admin.run.conversations.summary', ['held' => $conversations->filter(fn ($item) => $item->held_at->isPast())->count()]) }}</p>
                <ul class="flex flex-col gap-1 text-sm">
                    @foreach ($conversations as $item)
                        <li wire:key="conversation-{{ $item->id }}" class="flex flex-wrap items-center justify-between gap-2">
                            <span>
                                {{ $item->held_at->format('Y.m.d. H:i') }} · @if ($item->withUser)<x-admin.user-link :user="$item->withUser" />@else{{ $item->withLabel() }}@endif
                                @if ($item->admin) · {{ $item->admin->name }} @endif
                                @if ($item->note) · <span class="text-grey-700">{{ $item->note }}</span> @endif
                            </span>
                            <x-ui.button
                                tone="danger"
                                size="sm"
                                wire:click="removeConversation({{ $item->id }})"
                                wire:confirm="{{ __('admin.run.conversations.confirm_remove') }}"
                                data-confirm-tone="danger"
                                :data-confirm-label="__('admin.run.conversations.remove')"
                            >{{ __('admin.run.conversations.remove') }}</x-ui.button>
                        </li>
                    @endforeach
                </ul>
            @endif

            <form wire:submit="addConversation" class="grid gap-3 md:grid-cols-3">
                <x-form.input name="conversation.held_at" type="datetime-local" wire:model="conversation.held_at" :label="__('admin.run.conversations.held_at')" required />
                <x-form.select name="conversation.with_kind" wire:model.live="conversation.with_kind" :label="__('admin.run.conversations.with_kind')">
                    @foreach (\App\Models\MegisConversation::WITH as $kind)
                        <option value="{{ $kind }}">{{ __('admin.run.conversations.with.'.$kind) }}</option>
                    @endforeach
                </x-form.select>
                @if ($conversation['with_kind'] === 'external')
                    <x-form.input name="conversation.with_name" wire:model="conversation.with_name" :label="__('admin.run.conversations.with_name')" required />
                @else
                    <x-form.select name="conversation.with_user_id" wire:model="conversation.with_user_id" :label="__('admin.run.conversations.with_label')">
                        <option value="">–</option>
                        @foreach ($conversation['with_kind'] === 'leader' ? $main->leaders : $peerStates->pluck('peer.user') as $person)
                            <option value="{{ $person->id }}">{{ $person->name }}</option>
                        @endforeach
                    </x-form.select>
                @endif
                <x-form.select name="conversation.admin_id" wire:model="conversation.admin_id" :label="__('admin.run.conversations.admin')">
                    <option value="">–</option>
                    @foreach ($admins as $admin)
                        <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                    @endforeach
                </x-form.select>
                <div class="md:col-span-2">
                    <x-form.input name="conversation.note" wire:model="conversation.note" :label="__('admin.run.conversations.note')" />
                </div>
                <div class="flex flex-wrap items-center gap-3 md:col-span-3">
                    <x-ui.button type="submit" tone="outline" size="sm" icon="plus">{{ __('admin.run.conversations.add') }}</x-ui.button>
                    <x-ui.button tone="ghost" size="sm" icon="upload" :href="route('admin.diagnoses.upload', ['diagnozis' => $diagnosis->id])">{{ __('admin.run.conversations.upload') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>


    </div>
</div>
