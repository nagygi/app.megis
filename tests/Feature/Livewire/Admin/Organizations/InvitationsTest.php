<?php

use App\Livewire\Admin\Organizations\Invitations;
use App\Models\Organization;
use Livewire\Livewire;

it('shows the default texts in the fields', function () {
    actingAsAdmin();
    $organization = Organization::factory()->create();

    Livewire::test(Invitations::class, ['organization' => $organization])
        ->assertSet('texts.client_invitation.subject', __('mail.client_invitation.subject'))
        ->assertSet('texts.client_invitation.body', __('mail.client_invitation.body'))
        ->assertSet('texts.diagnosis_leader.body_existing', __('mail.diagnosis_leader.body_existing'))
        ->assertSee('{küldő}')
        ->assertDontSee(__('admin.invitations.custom'));
});

it('stores only the texts that differ from the default', function () {
    actingAsAdmin();
    $organization = Organization::factory()->create();

    Livewire::test(Invitations::class, ['organization' => $organization])
        ->set('texts.client_invitation.body', "  Kedves Kolléga!\r\n\r\n\r\n{küldő} meghívott a(z) {szervezet} csapatába.  ")
        ->set('texts.organization_added.subject', '')
        ->call('save')
        ->assertHasNoErrors()
        ->assertSee(__('admin.common.saved'))
        ->assertSee(__('admin.invitations.custom'))
        // An emptied field shows the default again: that is what goes out.
        ->assertSet('texts.organization_added.subject', __('mail.organization_added.subject'));

    expect($organization->refresh()->invitation_texts)->toBe([
        'client_invitation' => ['body' => "Kedves Kolléga!\n\n{küldő} meghívott a(z) {szervezet} csapatába."],
    ]);
});

it('stores nothing when the defaults are saved unchanged', function () {
    actingAsAdmin();
    $organization = Organization::factory()->create();

    Livewire::test(Invitations::class, ['organization' => $organization])
        ->call('save')
        ->assertHasNoErrors();

    expect($organization->refresh()->invitation_texts)->toBeNull();
});

it('rejects a placeholder the mail cannot fill', function () {
    actingAsAdmin();
    $organization = Organization::factory()->create();

    Livewire::test(Invitations::class, ['organization' => $organization])
        ->set('texts.organization_added.body', '{küldő} hozzáadott a(z) {szervezet} szervezethez.')
        ->set('texts.client_invitation.subject', str_repeat('a', 256))
        ->call('save')
        ->assertHasErrors(['texts.organization_added.body', 'texts.client_invitation.subject' => 'max'])
        ->assertSee('Ismeretlen helyettesítő: {küldő}. Ebben a levélben ezek használhatók: {szervezet}.');

    expect($organization->refresh()->invitation_texts)->toBeNull();
});

it('restores the default text of one mail and keeps the others', function () {
    actingAsAdmin();
    $organization = Organization::factory()->create(['invitation_texts' => [
        'client_invitation' => ['subject' => 'Saját tárgy'],
        'diagnosis_peer' => ['body' => '{vezető} kíváncsi rád.'],
    ]]);

    Livewire::test(Invitations::class, ['organization' => $organization])
        ->assertSet('texts.client_invitation.subject', 'Saját tárgy')
        ->call('restoreDefault', 'client_invitation')
        ->assertSet('texts.client_invitation.subject', __('mail.client_invitation.subject'))
        ->assertSee(__('admin.invitations.restored'));

    expect($organization->refresh()->invitation_texts)->toBe([
        'diagnosis_peer' => ['body' => '{vezető} kíváncsi rád.'],
    ]);
});

it('shows the Ügyfélmérés invitation only where the Ügyfélmérés is on', function () {
    actingAsAdmin();

    Livewire::test(Invitations::class, ['organization' => Organization::factory()->create()])
        ->assertDontSee(__('admin.invitations.mails.external_client.title'));

    Livewire::test(Invitations::class, ['organization' => Organization::factory()->withExternalClients()->create()])
        ->assertSee(__('admin.invitations.mails.external_client.title'));
});

it('keeps customers off the tab', function () {
    $organization = Organization::factory()->create();
    actingAsCustomer(customerOf($organization));

    $this->get(route('admin.organizations.invitations', $organization))->assertForbidden();
});
