<?php

namespace App\Mail;

use App\Enums\InvitationMail;
use App\Models\ExternalClient;
use App\Models\MainDiagnosis;
use App\Models\User;
use App\Services\Organizations\InvitationTexts;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * A client user's invitation to the Ügyfélmérés when the diagnosis starts
 * running (35 · 35.5): a personal link, no password needed.
 */
class ExternalClientInvitationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public MainDiagnosis $main,
        public ExternalClient $client,
        public User $user,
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
            markdown: 'mail.external-client-invitation',
            with: [
                'intro' => $this->invitationText('body'),
                'url' => route('external.invitation.show', $this->token),
            ],
        );
    }

    /**
     * The organization's own text, or the default (36 · 36.1).
     */
    private function invitationText(string $field): string
    {
        $organization = $this->client->organization;

        return app(InvitationTexts::class)->render($organization, InvitationMail::ExternalClient, $field, [
            'szervezet' => $organization->name,
            'dátum' => $this->main->readingStartsOn()->copy()->subDay()->format('Y.m.d.'),
        ]);
    }
}
