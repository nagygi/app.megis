{{--
    A search among the organization's users that adds one on click: the team's
    form (02 · 2.4) and A1 (17 · 17.2). The candidates open under the field;
    ↓ and ↑ walk them, Enter adds the first, Esc closes. The Livewire component
    holds the search ("model"), the candidates (memberships) and the add methods.
--}}
@props([
    'id',
    'label',
    'help' => null,
    'placeholder' => null,
    'candidates',
    'hasCandidates' => true,
    'noCandidates' => null,
    'model',
    'add',
    'addFirst',
])

<div
    x-data="{
        open: false,
        options() {
            return [...this.$refs.candidates.querySelectorAll('button')];
        },
        move(step) {
            const options = this.options();
            const index = options.indexOf(document.activeElement) + step;
            index < 0 ? this.$refs.search.focus() : options[Math.min(index, options.length - 1)]?.focus();
        },
    }"
    @click.outside="open = false"
    @focusout="if (! $el.contains($event.relatedTarget)) open = false"
    @keydown.escape="open = false"
    {{ $attributes->class('flex flex-col gap-1.5') }}
>
    <label for="{{ $id }}-search" class="text-sm font-medium">{{ $label }}</label>
    <div class="relative">
        <x-megis.icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-grey-600" />
        <input
            id="{{ $id }}-search"
            x-ref="search"
            type="search"
            wire:model.live.debounce.300ms="{{ $model }}"
            placeholder="{{ $placeholder ?? __('admin.teams.add_member_placeholder') }}"
            autocomplete="off"
            aria-controls="{{ $id }}-candidates"
            @if ($help) aria-describedby="{{ $id }}-search-help" @endif
            @focus="open = true"
            @input="open = true"
            @keydown.enter.prevent="$wire.{{ $addFirst }}($el.value)"
            @keydown.down.prevent="open = true; $nextTick(() => move(1))"
            class="field w-full pl-10"
        >
        <x-ui.card
            padding="none"
            id="{{ $id }}-candidates"
            x-ref="candidates"
            x-show="open"
            x-cloak
            x-on:keydown.down.prevent="move(1)"
            x-on:keydown.up.prevent="move(-1)"
            class="absolute inset-x-0 top-full z-30 mt-1.5 flex max-h-72 flex-col gap-0.5 overflow-y-auto p-2 text-charcoal"
        >
            @forelse ($candidates as $candidate)
                <button
                    type="button"
                    wire:key="{{ $id }}-candidate-{{ $candidate->user_id }}"
                    wire:click="{{ $add }}({{ $candidate->user_id }})"
                    @click="$refs.search.focus()"
                    class="flex min-h-10 w-full items-center gap-3 rounded-field px-3 py-2 text-left hover:bg-grey-100 focus-visible:bg-grey-100"
                >
                    <x-megis.icon name="plus" class="shrink-0 text-grey-600" />
                    <span class="min-w-0 flex-1">
                        <span class="block font-semibold">{{ $candidate->user->name }}</span>
                        @if ($candidate->user->name !== $candidate->user->email)
                            <span class="block text-sm break-all text-grey-700">{{ $candidate->user->email }}</span>
                        @endif
                    </span>
                </button>
            @empty
                <p class="px-3 py-2 text-sm text-grey-700">{{ $hasCandidates ? __('admin.common.empty') : ($noCandidates ?? __('admin.teams.no_candidates')) }}</p>
            @endforelse
        </x-ui.card>
    </div>
    @if ($help)
        <p id="{{ $id }}-search-help" class="text-sm text-grey-600">{{ $help }}</p>
    @endif
</div>
