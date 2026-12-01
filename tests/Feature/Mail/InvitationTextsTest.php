<?php

use App\Mail\ClientInvitationMail;
use App\Mail\DiagnosisLeaderInvitationMail;
use App\Mail\DiagnosisPeerInvitationMail;
use App\Mail\ExternalClientInvitationMail;
use App\Mail\OrganizationAddedMail;
use App\Models\Organization;
use App\Models\User;

it('sends the default subject and text where the organization keeps them', function () {
    $organization = Organization::factory()->create(['name' => 'Fényes Kft.']);
    $inviter = User::factory()->admin()->create();

    $mail = new ClientInvitationMail(User::factory()->create(), $organization, $inviter, 'token');

    $mail->assertHasSubject('Meghívó a mégis-be')
        ->assertSeeInText($inviter->name.' meghívott a mégis-be, a(z) Fényes Kft. felhasználójaként.');
});

it("sends the organization's own subject and text, with the placeholders filled", function () {
    $organization = Organization::factory()->create(['name' => 'Fényes Kft.', 'invitation_texts' => [
        'client_invitation' => [
            'subject' => 'Gyere a {szervezet} csapatába',
            'body' => "Kedves Kolléga!\n\n{küldő} vár a mégis-ben.\n  Üdv: a HR",
        ],
    ]]);
    $inviter = User::factory()->admin()->create();

    $mail = new ClientInvitationMail(User::factory()->create(), $organization, $inviter, 'token');
    $html = $mail->render();

    $mail->assertHasSubject('Gyere a Fényes Kft. csapatába');
    // A blank line starts a paragraph, a single line break stays one, an indented line is no code block.
    expect($html)->toMatch('/Kedves Kolléga!<\/p>\s*<p[^>]*>'.preg_quote($inviter->name, '/').' vár a mégis-ben\.<br ?\/?>\s*Üdv: a HR<\/p>/u')
        ->not->toContain('<code');
});

it('keeps HTML and links in the text as plain text', function () {
    $organization = Organization::factory()->create(['invitation_texts' => [
        'organization_added' => ['body' => '<b>Fontos</b> [itt](https://pelda.test)'],
    ]]);

    $mail = new OrganizationAddedMail(User::factory()->create(), $organization);

    $mail->assertSeeInHtml('<b>Fontos</b>')
        ->assertDontSeeInHtml('<b>Fontos</b>', false)
        ->assertDontSeeInHtml('href="https://pelda.test"', false)
        ->assertHasSubject('Hozzáadtunk a(z) '.$organization->name.' szervezethez');
});

it("sends the leader the organization's text for a new account and the default for an existing one", function () {
    $setup = diagnosisTeam(peers: 0);
    $setup['organization']->update(['invitation_texts' => [
        'diagnosis_leader' => [
            'subject' => '{alany}: indul a diagnózis',
            'body_new' => '{küldő} téged kért meg, hogy vezesd a(z) {alany} diagnózisát ({szervezet}, {perc} perc).',
        ],
    ]]);
    $main = startMainDiagnosis($setup, invite: false);
    $team = $setup['team']->name;

    $new = new DiagnosisLeaderInvitationMail($main, $setup['leader'], $setup['admin'], 'token', 40);
    $new->assertHasSubject($team.': indul a diagnózis')
        ->assertSeeInText($setup['admin']->name.' téged kért meg, hogy vezesd a(z) '.$team.' diagnózisát ('.$setup['organization']->name.', 40 perc).');

    $existing = new DiagnosisLeaderInvitationMail($main, $setup['leader'], $setup['admin'], null, 40);
    $existing->assertSeeInText('Elindult a(z) '.$team.' diagnózisa a mégis-ben.');
});

it("sends a peer the organization's own text", function () {
    $setup = diagnosisTeam(peers: 1);
    $setup['organization']->update(['invitation_texts' => [
        'diagnosis_peer' => ['body' => '{vezető} kíváncsi rád, {perc} perc.'],
    ]]);
    $main = startMainDiagnosis($setup);

    $mail = new DiagnosisPeerInvitationMail($main, $setup['peers'][0], null);

    $mail->assertHasSubject('Hogyan látod te a(z) '.$setup['team']->name.' működését?')
        ->assertSeeInText($setup['leader']->name.' kíváncsi rád, '.$main->peerMinutes().' perc.');
});

it("sends a client user the organization's own Ügyfélmérés text", function () {
    [$main, $client, $user] = diagnosisWithClient(start: false);
    $client->organization->update(['invitation_texts' => [
        'external_client' => ['subject' => 'Kérdezne a(z) {szervezet}', 'body' => 'Várjuk a válaszod {dátum} napig.'],
    ]]);

    $mail = new ExternalClientInvitationMail($main, $client->refresh(), $user, 'token');

    $mail->assertHasSubject('Kérdezne a(z) '.$client->organization->name)
        ->assertSeeInText('Várjuk a válaszod '.$main->readingStartsOn()->subDay()->format('Y.m.d.').' napig.');
});
