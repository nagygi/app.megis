{{-- V9 · Indul a diagnózis, who sees what before the start (23 · 23.4); the peer's own "Ki lát mit" from the Profile (31 · 31.5). --}}
<div class="flex max-w-2xl flex-col gap-6">
    <x-ui.flash />

    <dl class="flex flex-col gap-3">
        @foreach ($actors as $key => $lines)
            <x-ui.card padding="sm" class="flex flex-col gap-1">
                <dt class="font-semibold">{{ trans_choice('diagnosis.visibility.actor.'.$key, $leaderCount) }}</dt>
                <dd class="flex items-start gap-2"><x-megis.icon name="check" class="mt-1 text-green" :label="__('diagnosis.visibility.sees')" /> {{ $lines['sees'] }}</dd>
                <dd class="flex items-start gap-2 text-grey-700"><x-megis.icon name="close" class="mt-1" :label="__('diagnosis.visibility.not')" /> {{ $lines['not'] }}</dd>
            </x-ui.card>
        @endforeach
    </dl>

    @if (! $isLeader)
        <x-ui.notice>{{ __('diagnosis.visibility.peer.informs') }}</x-ui.notice>
    @elseif ($main->stage->isBeforeRunning())
        <div class="flex flex-col gap-3">
            @if ($missing)
                <x-ui.notice tone="warning">
                    {{ __('diagnosis.step_missing', ['step' => $missing->step->label()]) }}
                    <x-slot:action>
                        <x-ui.button tone="outline" size="sm" :href="$missingUrl">{{ __('diagnosis.visibility.go_to_missing') }}</x-ui.button>
                    </x-slot:action>
                </x-ui.notice>
            @endif
            {{-- Several leaders: it starts once every one of them is done (23 · 23.4). --}}
            @if ($waiting !== [])
                <x-ui.notice tone="warning" role="status">
                    <p>{{ __('diagnosis.visibility.waiting_for', ['names' => \App\Models\MainDiagnosis::joinNames(array_column($waiting, 'name'))]) }}</p>
                    <ul class="mt-1 flex flex-col gap-0.5 text-sm">
                        @foreach ($waiting as $leader)
                            <li>{{ trans_choice('diagnosis.visibility.waiting_leader', $leader['missing'], ['name' => $leader['name'], 'count' => $leader['missing']]) }}</li>
                        @endforeach
                    </ul>
                </x-ui.notice>
            @endif
            <div>
                @if ($canStart)
                    <x-ui.button size="lg" icon-right="arrow-right" wire:click="startDiagnosis">{{ __('diagnosis.visibility.start') }}</x-ui.button>
                @elseif ($missingUrl)
                    <x-ui.button size="lg" icon-right="arrow-right" :href="$missingUrl" aria-disabled="true">{{ __('diagnosis.visibility.start') }}</x-ui.button>
                @else
                    <x-ui.button size="lg" icon-right="arrow-right" disabled>{{ __('diagnosis.visibility.start') }}</x-ui.button>
                @endif
            </div>
        </div>
    @else
        <x-ui.notice>{{ __('diagnosis.visibility.running') }}</x-ui.notice>
    @endif
</div>
