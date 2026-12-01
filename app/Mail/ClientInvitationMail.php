<?php

namespace App\Mail;

use App\Enums\InvitationMail;
use App\Models\Organization;
use App\Models\User;
use App\Services\Organizations\InvitationTexts;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Registration link for a new customer, valid for 14 days (02 · 2.5, 14 · 14.1).
 */
class ClientInvitationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Organization $organization,
        public User $inviter,
        public string $token,
    ) {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->invitationText('subject'));
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.client-invitation',
            with: [
                'intro' => $this->invitationText('body'),
                'url' => route('client.invitation.show', $this->token),
            ],
        );
    }

    /**
     * The organization's own text, or the default (36 · 36.1).
     */
    private function invitationText(string $field): string
    {
        return app(InvitationTexts::class)->render($this->organization, InvitationMail::ClientInvitation, $field, [
            'küldő' => $this->inviter->name,
            'szervezet' => $this->organization->name,
        ]);
    }
}
