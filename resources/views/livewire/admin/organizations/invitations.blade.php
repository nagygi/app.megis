{{-- The organization's Meghívók tab (36 · 36.1): one card per invitation mail. --}}
<div>
    <x-ui.flash class="mb-6" />

    <x-admin.page-header :title="__('admin.organizations.tabs.invitations')" :description="__('admin.invitations.intro')" />

    <form wire:submit="save" class="flex flex-col gap-6">
        @foreach ($mails as $mail)
            <x-ui.card as="section" bordered padding="lg" wire:key="invitation-{{ $mail->value }}" aria-labelledby="invitation-{{ $mail->value }}-title" class="flex flex-col gap-5 *:max-w-3xl">
                <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2">
                    <div class="flex flex-col gap-1">
                        <h2 id="invitation-{{ $mail->value }}-title" class="flex flex-wrap items-center gap-2 text-lg font-semibold">
                            {{ $mail->label() }}
                            @if ($custom[$mail->value])
                                <x-ui.badge tone="green">{{ __('admin.invitations.custom') }}</x-ui.badge>
                            @endif
                        </h2>
                        <p class="text-sm text-grey-700">{{ __('admin.invitations.mails.'.$mail->value.'.when') }}</p>
                    </div>

                    @if ($custom[$mail->value])
                        <x-ui.button tone="ghost" size="sm" icon="refresh" wire:click="restoreDefault('{{ $mail->value }}')" wire:confirm="{{ __('admin.invitations.confirm_restore') }}">
                            {{ __('admin.invitations.restore') }}
                        </x-ui.button>
                    @endif
                </div>

                @foreach ($mail->fields() as $field)
                    @if ($field === 'subject')
                        <x-form.input
                            :name="'texts.'.$mail->value.'.'.$field"
                            wire:model="texts.{{ $mail->value }}.{{ $field }}"
                            :label="__('admin.invitations.fields.'.$field)"
                            maxlength="255"
                        />
                    @else
                        <x-form.textarea
                            :name="'texts.'.$mail->value.'.'.$field"
                            wire:model="texts.{{ $mail->value }}.{{ $field }}"
                            :label="__('admin.invitations.fields.'.$field)"
                            rows="4"
                            maxlength="3000"
                        />
                    @endif
                @endforeach

                <div class="flex flex-col gap-2 text-sm text-grey-700">
                    <div>
                        <p class="font-medium text-charcoal">{{ __('admin.invitations.placeholders_label') }}</p>
                        <ul>
                            @foreach ($mail->placeholders() as $placeholder)
                                <li><code class="font-semibold text-charcoal">{{ str($placeholder)->wrap('{', '}') }}</code> – {{ __('admin.invitations.placeholders.'.$placeholder) }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <p>{{ $mail->fixedPart() }}</p>
                </div>
            </x-ui.card>
        @endforeach

        <div>
            <x-ui.button type="submit">{{ __('admin.common.save') }}</x-ui.button>
        </div>
    </form>
</div>
