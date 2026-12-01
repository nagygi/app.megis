<?php

namespace App\Services\Organizations;

use App\Enums\InvitationMail;
use App\Models\Organization;

/**
 * The subject and text of an organization's invitation mails (36 · 36.1):
 * its own text where it rewrote one, the default from lang/hu/mail.php
 * elsewhere. Only what differs from the default is stored, so a later fix of
 * a default text reaches every organization that kept it.
 */
class InvitationTexts
{
    public function default(InvitationMail $mail, string $field): string
    {
        return __('mail.'.$mail->value.'.'.$field);
    }

    /**
     * The organization's own text, null where it keeps the default.
     */
    public function custom(Organization $organization, InvitationMail $mail, string $field): ?string
    {
        $text = $organization->invitation_texts[$mail->value][$field] ?? null;

        return is_string($text) && $text !== '' ? $text : null;
    }

    public function text(Organization $organization, InvitationMail $mail, string $field): string
    {
        return $this->custom($organization, $mail, $field) ?? $this->default($mail, $field);
    }

    public function isCustom(Organization $organization, InvitationMail $mail): bool
    {
        return collect($mail->fields())->contains(fn (string $field) => $this->custom($organization, $mail, $field) !== null);
    }

    /**
     * The text as the mail sends it: the placeholders filled, the subject on
     * one line, the body as Markdown paragraphs. A blank line starts a new
     * paragraph, a single line break stays a line break, and the leading
     * spaces go, or Markdown would make a code block of an indented line.
     * HTML and links stay plain text (Markdown::withSecuredEncoding).
     *
     * @param  array<string, string|int|null>  $values  placeholder (without braces) => value
     */
    public function render(Organization $organization, InvitationMail $mail, string $field, array $values): string
    {
        $replace = [];

        foreach ($values as $placeholder => $value) {
            $replace['{'.$placeholder.'}'] = (string) $value;
        }

        $text = strtr($this->text($organization, $mail, $field), $replace);

        if ($field === 'subject') {
            return trim((string) preg_replace('/\s+/u', ' ', $text));
        }

        return collect(explode("\n\n", $this->normalize($text)))
            ->map(fn (string $paragraph) => collect(explode("\n", $paragraph))->map(fn (string $line) => trim($line))->implode("  \n"))
            ->implode("\n\n");
    }

    /**
     * Stores the given texts. A field left empty, or equal to the default,
     * is not stored: the default goes out.
     *
     * @param  array<string, array<string, ?string>>  $texts  mail => field => text
     */
    public function save(Organization $organization, array $texts): void
    {
        $stored = [];

        foreach (InvitationMail::cases() as $mail) {
            foreach ($mail->fields() as $field) {
                $text = $this->normalize((string) ($texts[$mail->value][$field] ?? ''));

                if ($text !== '' && $text !== $this->normalize($this->default($mail, $field))) {
                    $stored[$mail->value][$field] = $text;
                }
            }
        }

        $organization->update(['invitation_texts' => $stored === [] ? null : $stored]);
    }

    /**
     * Back to the default subject and text of one mail.
     */
    public function restore(Organization $organization, InvitationMail $mail): void
    {
        $stored = $organization->invitation_texts ?? [];
        unset($stored[$mail->value]);

        $organization->update(['invitation_texts' => $stored === [] ? null : $stored]);
    }

    /**
     * The {…} tokens of the text this mail cannot fill, with their braces.
     *
     * @return list<string>
     */
    public function unknownPlaceholders(InvitationMail $mail, string $text): array
    {
        preg_match_all('/\{([^{}\n]*)\}/u', $text, $matches);

        return collect($matches[1])
            ->reject(fn (string $placeholder) => in_array($placeholder, $mail->placeholders(), true))
            ->map(fn (string $placeholder) => '{'.$placeholder.'}')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Unix line breaks, no surrounding whitespace, at most one blank line.
     */
    private function normalize(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);

        return trim((string) preg_replace('/\n\s*\n/u', "\n\n", $text));
    }
}
