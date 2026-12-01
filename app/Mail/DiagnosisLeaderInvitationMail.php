<?php

namespace App\Mail;

use App\Enums\InvitationMail;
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
 * The leader's invitation, the first gate of a main diagnosis (17 · 17.2).
 * A new account gets the registration link, an existing one the V1 link;
 * also sent to the new leader after a change (17 · 17.7).
 */
class DiagnosisLeaderInvitationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public MainDiagnosis $main,
        public User $leader,
        public User $inviter,
        public ?string $token,
        public int $minutes,
    ) {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->invitationText('subject'));
    }

    public function content(): Content
    {
        $diagnosis = $this->main->diagnosis;
        $replace = [
            'minutes' => $this->minutes,
            'date' => $this->main->starts_on?->format('m.d.'),
        ];

        return new Content(
            markdown: 'mail.diagnosis-leader-invitation',
            with: [
                'intro' => $this->invitationText($this->token === null ? 'body_existing' : 'body_new'),
                'timing' => $this->main->starts_on === null
                    ? __('mail.diagnosis_leader.timing_open', $replace)
                    : __('mail.diagnosis_leader.timing', $replace),
                'url' => $this->token === null
                    ? route('client.diagnosis.show', [$diagnosis->organization, $diagnosis])
                    : route('client.invitation.show', $this->token),
            ],
        );
    }

    /**
     * The organization's own text, or the default (36 · 36.1).
     */
    private function invitationText(string $field): string
    {
        $organization = $this->main->diagnosis->organization;

        return app(InvitationTexts::class)->render($organization, InvitationMail::DiagnosisLeader, $field, [
            'küldő' => $this->inviter->name,
            'alany' => $this->main->subjectName(),
            'perc' => $this->minutes,
            'szervezet' => $organization->name,
        ]);
    }
}
