<?php

namespace App\Enums;

use App\Models\Organization;

/**
 * The invitation mails whose subject and text an organization may rewrite
 * (36 · 36.1). The value is the mail's key in lang/hu/mail.php, where the
 * default texts are, with {placeholder} tokens.
 */
enum InvitationMail: string
{
    case ClientInvitation = 'client_invitation';
    case OrganizationAdded = 'organization_added';
    case DiagnosisLeader = 'diagnosis_leader';
    case DiagnosisPeer = 'diagnosis_peer';
    case ExternalClient = 'external_client';

    public function label(): string
    {
        return __('admin.invitations.mails.'.$this->value.'.title');
    }

    /**
     * The rewritable fields: the subject, and the text above the button. The
     * leader's text differs for a new account and an existing one.
     *
     * @return list<string>
     */
    public function fields(): array
    {
        return match ($this) {
            self::DiagnosisLeader => ['subject', 'body_new', 'body_existing'],
            default => ['subject', 'body'],
        };
    }

    /**
     * The placeholders this mail fills, without the braces.
     *
     * @return list<string>
     */
    public function placeholders(): array
    {
        return match ($this) {
            self::ClientInvitation => ['küldő', 'szervezet'],
            self::OrganizationAdded => ['szervezet'],
            self::DiagnosisLeader => ['küldő', 'alany', 'perc', 'szervezet'],
            self::DiagnosisPeer => ['vezető', 'alany', 'perc', 'szervezet'],
            self::ExternalClient => ['szervezet', 'dátum'],
        };
    }

    /**
     * The Ügyfélmérés invitation only goes out where the Ügyfélmérés is on (35).
     */
    public function appliesTo(Organization $organization): bool
    {
        return $this !== self::ExternalClient || $organization->usesExternalClients();
    }

    /**
     * What the mail adds below the text, which is not rewritable.
     */
    public function fixedPart(): string
    {
        return __('admin.invitations.mails.'.$this->value.'.fixed', [
            'action' => __('mail.'.$this->value.'.action'),
            'validity' => __('mail.client_invitation.validity'),
        ]);
    }
}
