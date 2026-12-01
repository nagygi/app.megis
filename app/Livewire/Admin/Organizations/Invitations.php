<?php

namespace App\Livewire\Admin\Organizations;

use App\Enums\InvitationMail;
use App\Models\Organization;
use App\Services\Organizations\InvitationTexts;
use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Component;

/**
 * The organization's Meghívók tab (36 · 36.1): the subject and text of its
 * invitation mails. Every field shows the text that goes out, the default
 * until the admin rewrites it; an emptied field goes back to the default.
 */
class Invitations extends Component
{
    public Organization $organization;

    /**
     * @var array<string, array<string, string>> mail => field => text
     */
    public array $texts = [];

    public function mount(Organization $organization, InvitationTexts $invitationTexts): void
    {
        Gate::authorize('update', $organization);

        $this->organization = $organization;

        foreach (InvitationMail::cases() as $mail) {
            $this->fillMail($mail, $invitationTexts);
        }
    }

    public function save(InvitationTexts $invitationTexts): void
    {
        Gate::authorize('update', $this->organization);

        $rules = [];
        $attributes = [];

        foreach (InvitationMail::cases() as $mail) {
            foreach ($mail->fields() as $field) {
                $key = 'texts.'.$mail->value.'.'.$field;
                $rules[$key] = ['nullable', 'string', $field === 'subject' ? 'max:255' : 'max:3000', $this->knownPlaceholders($mail, $invitationTexts)];
                $attributes[$key] = __('admin.invitations.fields.'.$field);
            }
        }

        $this->validate($rules, attributes: $attributes);

        $invitationTexts->save($this->organization, $this->texts);

        // An emptied field shows the default again, as it goes out.
        foreach (InvitationMail::cases() as $mail) {
            $this->fillMail($mail, $invitationTexts);
        }

        session()->flash('status', __('admin.common.saved'));
    }

    public function restoreDefault(string $mail, InvitationTexts $invitationTexts): void
    {
        Gate::authorize('update', $this->organization);

        $mail = InvitationMail::tryFrom($mail) ?? abort(404);

        $invitationTexts->restore($this->organization, $mail);
        $this->fillMail($mail, $invitationTexts);
        $this->resetValidation(collect($mail->fields())->map(fn (string $field) => 'texts.'.$mail->value.'.'.$field)->all());

        session()->flash('status', __('admin.invitations.restored'));
    }

    public function render(): View
    {
        $invitationTexts = app(InvitationTexts::class);
        $mails = collect(InvitationMail::cases())->filter(fn (InvitationMail $mail) => $mail->appliesTo($this->organization));

        return view('livewire.admin.organizations.invitations', [
            'mails' => $mails,
            'custom' => $mails->mapWithKeys(fn (InvitationMail $mail) => [$mail->value => $invitationTexts->isCustom($this->organization, $mail)]),
        ])->layout('layouts::admin')->title($this->organization->name);
    }

    private function fillMail(InvitationMail $mail, InvitationTexts $invitationTexts): void
    {
        foreach ($mail->fields() as $field) {
            $this->texts[$mail->value][$field] = $invitationTexts->text($this->organization, $mail, $field);
        }
    }

    /**
     * A {…} token the mail cannot fill would go out as it is.
     */
    private function knownPlaceholders(InvitationMail $mail, InvitationTexts $invitationTexts): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($mail, $invitationTexts): void {
            $unknown = $invitationTexts->unknownPlaceholders($mail, (string) $value);

            if ($unknown !== []) {
                $fail(__('admin.invitations.unknown_placeholder', [
                    'placeholders' => implode(', ', $unknown),
                    'allowed' => collect($mail->placeholders())->map(fn (string $placeholder) => '{'.$placeholder.'}')->implode(', '),
                ]));
            }
        };
    }
}
