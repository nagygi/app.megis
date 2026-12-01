<?php

use App\Enums\MainDiagnosisStage;
use App\Enums\MembershipStatus;
use App\Livewire\Admin\Diagnoses\Form as DiagnosisForm;
use App\Livewire\Admin\Diagnoses\Index;
use App\Livewire\Admin\MainDiagnoses\Form;
use App\Livewire\Admin\MainDiagnoses\Subdiagnoses;
use App\Livewire\Admin\Organizations\Diagnoses;
use App\Mail\DiagnosisLeaderInvitationMail;
use App\Models\Diagnosis;
use App\Models\DiagnosisType;
use App\Models\MainDiagnosis;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

it('starts a team diagnosis on A1 and sends the leader invitation', function () {
    Mail::fake();
    $setup = diagnosisTeam(peers: 2);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->assertSet('contact_admin_id', $setup['admin']->id)
        ->set('team_id', $setup['team']->id)
        ->set('leaderIds', [$setup['leader']->id])
        ->assertSet('peers', [$setup['peers'][0]->id => true, $setup['peers'][1]->id => true])
        ->set('peers.'.$setup['peers'][1]->id, false)
        ->set('starts_on', today()->addWeek()->toDateString())
        ->assertSet('publishes_on', today()->addWeek()->addDays(42)->toDateString())
        ->call('sendInvitation')
        ->assertHasNoErrors()
        ->assertRedirect();

    $main = MainDiagnosis::query()->sole();
    expect($main->stage)->toBe(MainDiagnosisStage::Invited)
        ->and($main->peers()->pluck('user_id')->all())->toBe([$setup['peers'][0]->id]);

    Mail::assertQueued(DiagnosisLeaderInvitationMail::class);
});

it('names the default diagnosis name after the subject on A1 (17 · 17.1)', function () {
    $setup = diagnosisTeam(peers: 1);
    actingAsAdmin($setup['admin']);

    Livewire::withQueryParams(['szervezet' => $setup['organization']->id])->test(Form::class)
        ->assertSee('„Csapat · Termék · a kezdés napja”')
        ->set('subject', 'person')
        ->assertSee('„Név · Termék · a kezdés napja”')
        ->assertDontSee('„Csapat · Termék · a kezdés napja”');
});

it('offers the name from the team, the product and the start, following the form until the admin writes their own (17 · 17.1)', function () {
    $setup = diagnosisTeam(peers: 1);
    actingAsAdmin($setup['admin']);
    $team = $setup['team']->name;

    $form = Livewire::withQueryParams(['szervezet' => $setup['organization']->id])->test(Form::class)
        ->assertSet('name', '')
        ->set('team_id', $setup['team']->id)
        ->assertSet('name', $team.' · Teljes · '.today()->addWeek()->format('Y.m.d.'))
        ->set('starts_on', today()->addDays(10)->toDateString())
        ->assertSet('name', $team.' · Teljes · '.today()->addDays(10)->format('Y.m.d.'))
        ->set('newTeam', true)
        ->set('new_team_name', 'Új csapat')
        ->assertSet('name', 'Új csapat · Teljes · '.today()->addDays(10)->format('Y.m.d.'))
        ->set('name', 'Őszi felmérés')
        ->set('new_team_name', 'Másik csapat')
        ->assertSet('name', 'Őszi felmérés')
        ->assertSee('Automatikus név');

    $form->call('resetName')
        ->assertSet('name', 'Másik csapat · Teljes · '.today()->addDays(10)->format('Y.m.d.'))
        ->set('name', '')
        ->assertSet('nameEdited', false)
        ->assertDontSee('Automatikus név');
});

it('saves the name the admin wrote on A1', function () {
    $setup = diagnosisTeam(peers: 1);
    actingAsAdmin($setup['admin']);

    Livewire::withQueryParams(['szervezet' => $setup['organization']->id])->test(Form::class)
        ->set('team_id', $setup['team']->id)
        ->set('name', 'Őszi felmérés')
        ->call('saveDraft')
        ->assertHasNoErrors();

    expect(MainDiagnosis::query()->sole()->diagnosis->name)->toBe('Őszi felmérés');
});

it('opens A1 again under the organization chosen on it', function () {
    $setup = diagnosisTeam(peers: 1);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->assertRedirect(route('admin.main-diagnoses.create', ['szervezet' => $setup['organization']->id]));
});

it('tells organizations of the same name apart by their address on A1', function () {
    actingAsAdmin();
    Organization::factory()->create(['name' => 'Acme Kft.', 'slug' => 'acme']);
    Organization::factory()->create(['name' => 'Acme Kft.', 'slug' => 'acme-2']);
    Organization::factory()->create(['name' => 'Béta Bt.', 'slug' => 'beta']);

    Livewire::test(Form::class)
        ->assertSee('Acme Kft. · /acme')
        ->assertSee('Acme Kft. · /acme-2')
        ->assertSee('Béta Bt.')
        ->assertDontSee('Béta Bt. · /beta');
});

it('warns on A1 that below three peers there will be no team average and gap', function (int $peers, bool $warns) {
    $setup = diagnosisTeam(peers: $peers);
    actingAsAdmin($setup['admin']);

    $component = Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $setup['team']->id)
        ->set('leaderIds', [$setup['leader']->id]);

    $warns
        ? $component->assertSee('Három társ alatt nem lesz csapat-átlag és rés')
        : $component->assertDontSee('Három társ alatt nem lesz csapat-átlag és rés');
})->with([
    'two peers' => [2, true],
    'three peers' => [3, false],
]);

it('saves a draft without sending anything', function () {
    Mail::fake();
    $setup = diagnosisTeam();
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class, ['organization_id' => $setup['organization']->id])
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $setup['team']->id)
        ->set('leaderIds', [$setup['leader']->id])
        ->call('saveDraft')
        ->assertHasNoErrors();

    expect(MainDiagnosis::query()->sole()->stage)->toBe(MainDiagnosisStage::Draft);
    Mail::assertNothingQueued();
});

it('creates a new team and a new leader', function () {
    Mail::fake();
    $setup = diagnosisTeam(peers: 0);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('newTeam', true)
        ->set('new_team_name', 'Új csapat')
        ->call('removeLeader', $setup['leader']->id)
        ->call('addNewLeader')
        ->set('newLeaders.0.last_name', 'Kovács')
        ->set('newLeaders.0.first_name', 'Dóra')
        ->set('newLeaders.0.email', 'dora@example.com')
        ->call('saveDraft')
        ->assertHasNoErrors();

    $main = MainDiagnosis::query()->sole();
    expect($main->diagnosis->team->name)->toBe('Új csapat')
        ->and($main->leaders->sole()->email)->toBe('dora@example.com');
});

it('puts users of the organization and new users into a new team on A1, as peers unless taken off (17 · 17.2)', function () {
    Mail::fake();
    $setup = diagnosisTeam(peers: 0);
    $outsiders = collect(range(1, 2))->map(function () use ($setup) {
        $user = User::factory()->create();
        Membership::factory()->for($setup['organization'])->for($user)->create();

        return $user;
    });
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('newTeam', true)
        ->set('new_team_name', 'Alapítók')
        ->assertSee('Csapattagok')
        ->call('addFirstMember', $outsiders[0]->email)
        ->call('addMember', $outsiders[1]->id)
        ->assertSet('peers', [$outsiders[0]->id => true, $outsiders[1]->id => true])
        ->set('peers.'.$outsiders[1]->id, false)
        ->call('addNewMember')
        ->set('newMembers.0.last_name', 'Új')
        ->set('newMembers.0.first_name', 'Ember')
        ->set('newMembers.0.email', 'uj.ember@example.com')
        ->call('addNewMember')
        ->set('newMembers.1.email', 'masik@example.com')
        ->set('newMembers.1.peer', false)
        ->call('saveDraft')
        ->assertHasNoErrors();

    $main = MainDiagnosis::query()->sole();
    $team = $main->diagnosis->team;
    $newUser = User::query()->where('email', 'uj.ember@example.com')->sole();

    expect($team->name)->toBe('Alapítók')
        ->and($team->users()->pluck('users.id')->sort()->values()->all())
        ->toEqualCanonicalizing([$setup['leader']->id, $outsiders[0]->id, $outsiders[1]->id, $newUser->id, User::query()->where('email', 'masik@example.com')->value('id')])
        ->and($main->peers()->pluck('user_id')->all())->toEqualCanonicalizing([$outsiders[0]->id, $newUser->id])
        ->and($newUser->memberships()->sole()->status)->toBe(MembershipStatus::Added)
        ->and($newUser->name)->toBe('Új Ember');
    Mail::assertNothingQueued();
});

it('adds users to an existing team on A1 and lists who is in it already', function () {
    $setup = diagnosisTeam(peers: 1);
    $outsider = User::factory()->create();
    Membership::factory()->for($setup['organization'])->for($outsider)->create();
    $inactive = User::factory()->create();
    Membership::factory()->for($setup['organization'])->for($inactive)->create(['status' => MembershipStatus::Inactive]);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $setup['team']->id)
        ->assertSee('Csapattagok')
        ->assertSee('csapat vezető')
        ->assertSee($setup['peers'][0]->name)
        ->call('addMember', $inactive->id)
        ->call('addMember', $setup['peers'][0]->id)
        ->assertSet('addedMemberIds', [])
        ->call('addMember', $outsider->id)
        ->assertSet('addedMemberIds', [$outsider->id])
        ->call('saveDraft')
        ->assertHasNoErrors();

    expect($setup['team']->users()->pluck('users.id')->all())->toContain($outsider->id)
        ->and(MainDiagnosis::query()->sole()->peers()->pluck('user_id')->all())->toEqualCanonicalizing([$setup['peers'][0]->id, $outsider->id]);
});

it('refuses a new team member already in the organization, twice on the form or over the headcount limit', function () {
    $setup = diagnosisTeam(peers: 1);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $setup['team']->id)
        ->call('addNewMember')
        ->set('newMembers.0.email', $setup['peers'][0]->email)
        ->call('addNewMember')
        ->set('newMembers.1.email', 'ketszer@example.com')
        ->call('addNewMember')
        ->set('newMembers.2.email', 'KETSZER@example.com')
        ->call('saveDraft')
        ->assertHasErrors(['newMembers.0.email', 'newMembers.1.email', 'newMembers.2.email']);

    $setup['organization']->update(['headcount_limit' => 2]);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $setup['team']->id)
        ->call('addNewMember')
        ->set('newMembers.0.email', 'sok@example.com')
        ->call('saveDraft')
        ->assertHasErrors(['newMembers']);

    expect(MainDiagnosis::query()->count())->toBe(0)
        ->and(User::query()->where('email', 'sok@example.com')->exists())->toBeFalse();
});

it('validates the subject, the team, the leader and the time window', function () {
    $setup = diagnosisTeam();
    actingAsAdmin($setup['admin']);
    $foreignTeam = Team::factory()->create();

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $foreignTeam->id)
        ->set('leaderIds', [User::factory()->create()->id])
        ->set('starts_on', today()->addWeek()->toDateString())
        ->set('publishes_on', today()->toDateString())
        ->call('saveDraft')
        ->assertHasErrors(['team_id', 'leaderIds.0', 'publishes_on']);

    expect(MainDiagnosis::query()->count())->toBe(0);
});

it('refuses a new leader who is already in the organization', function () {
    $setup = diagnosisTeam();
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $setup['team']->id)
        ->call('addNewLeader')
        ->set('newLeaders.0.last_name', 'Már')
        ->set('newLeaders.0.first_name', 'Tag')
        ->set('newLeaders.0.email', $setup['peers'][0]->email)
        ->call('saveDraft')
        ->assertHasErrors(['newLeaders.0.email']);
});

it('says when the product has no diagnosis flow', function () {
    $setup = diagnosisTeam(product: Product::SNAPSHOT_EXTERNAL);
    actingAsAdmin($setup['admin']);

    Livewire::withQueryParams(['szervezet' => $setup['organization']->id])->test(Form::class)
        ->assertSee('Ehhez a termékhez még nincs diagnózis-folyamat.');
});

it('greys out the invitation while the organization values are missing for a non-leader', function () {
    $setup = diagnosisTeam(organizationLeader: false, withValues: false);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $setup['team']->id)
        ->set('leaderIds', [$setup['leader']->id])
        ->assertSee('A szervezet értékeit előbb a szervezet vezetője vagy az admin adja meg');
});

it('changes the time window and the peers after the invitation, but not the team', function () {
    $setup = diagnosisTeam(peers: 2);
    $main = startMainDiagnosis($setup);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class, ['diagnosis' => $main->diagnosis])
        ->assertSet('peers', [$setup['peers'][0]->id => true, $setup['peers'][1]->id => true])
        ->set('publishes_on', today()->addWeeks(8)->toDateString())
        ->set('peers.'.$setup['peers'][0]->id, false)
        ->set('show_peer_quotes', false)
        ->call('saveDraft')
        ->assertHasNoErrors();

    $main->refresh();
    expect($main->publishes_on->toDateString())->toBe(today()->addWeeks(8)->toDateString())
        ->and($main->show_peer_quotes)->toBeFalse()
        ->and($main->peers()->pluck('user_id')->all())->toBe([$setup['peers'][1]->id]);
});

it('keeps the publishing day from the leader\'s deadline on until the diagnosis runs, then from today (MEGIS-7)', function () {
    $setup = diagnosisTeam(peers: 2);
    $main = startMainDiagnosis($setup);
    actingAsAdmin($setup['admin']);
    $deadline = $main->starts_on->toDateString();

    // Invited: the day before the deadline is refused, the deadline itself is fine.
    Livewire::test(Form::class, ['diagnosis' => $main->diagnosis])
        ->set('publishes_on', $main->starts_on->copy()->subDay()->toDateString())
        ->call('saveDraft')
        ->assertHasErrors(['publishes_on' => 'after_or_equal'])
        ->set('publishes_on', $deadline)
        ->call('saveDraft')
        ->assertHasNoErrors();

    expect($main->refresh()->publishes_on->toDateString())->toBe($deadline);

    // Running: the leader started, the deadline next week binds nothing.
    [$running, $runningMain] = runningDiagnosis();
    actingAsAdmin($running['admin']);

    Livewire::test(Form::class, ['diagnosis' => $runningMain->diagnosis])
        ->set('publishes_on', today()->toDateString())
        ->call('saveDraft')
        ->assertHasNoErrors();

    expect($runningMain->refresh()->publishes_on->isToday())->toBeTrue()
        ->and($runningMain->starts_on->isFuture())->toBeTrue();
});

it('picks the organization leader as the leader of a team (17 · 17.2)', function () {
    $setup = diagnosisTeam();
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->assertSet('leaderIds', [$setup['leader']->id])
        ->assertDontSee('a szervezet értékeit és a márkád alapját csak olvassa')
        ->call('addLeader', $setup['peers'][0]->id)
        ->assertSet('leaderIds', [$setup['leader']->id, $setup['peers'][0]->id])
        ->assertSee($setup['peers'][0]->name.' nem „szervezet vezetője” címkéjű', false)
        ->set('subject', 'person')
        ->assertSet('leaderIds', []);
});

it('adds a leader to a saved team diagnosis without an e-mail, invites them on request and takes one off (17 · 17.7)', function () {
    $setup = diagnosisTeam(peers: 1);
    $main = startMainDiagnosis($setup);
    $newLeader = $setup['peers'][0];
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class, ['diagnosis' => $main->diagnosis])
        ->assertDontSee('Meghívót küldök neki')
        ->call('addLeader', $newLeader->id)
        ->assertHasNoErrors();

    expect($main->refresh()->leaderIds())->toBe([$setup['leader']->id, $newLeader->id])
        ->and($main->peers()->where('user_id', $newLeader->id)->exists())->toBeFalse();
    Mail::assertNotQueued(DiagnosisLeaderInvitationMail::class, fn ($mail) => $mail->hasTo($newLeader->email));

    Livewire::test(Form::class, ['diagnosis' => $main->diagnosis])
        ->assertSee('Meghívót küldök neki')
        ->call('inviteLeader', $newLeader->id);

    Mail::assertQueued(DiagnosisLeaderInvitationMail::class, fn ($mail) => $mail->hasTo($newLeader->email));

    Livewire::test(Form::class, ['diagnosis' => $main->refresh()->diagnosis])
        ->assertDontSee('Meghívót küldök neki')
        ->call('removeLeader', $setup['leader']->id)
        ->assertHasNoErrors();

    expect($main->refresh()->leaderIds())->toBe([$newLeader->id])
        ->and($main->peers()->where('user_id', $setup['leader']->id)->exists())->toBeTrue();

    // The last leader stays.
    Livewire::test(Form::class, ['diagnosis' => $main->refresh()->diagnosis])
        ->call('removeLeader', $newLeader->id)
        ->assertSee(__('admin.main_diagnoses.last_leader'));

    expect($main->refresh()->leaderIds())->toBe([$newLeader->id]);

    Livewire::test(Form::class, ['diagnosis' => $main->refresh()->diagnosis])->call('close');

    expect($main->refresh()->stage)->toBe(MainDiagnosisStage::Closed);
});

it('starts a team diagnosis with the team\'s leaders and invites every one of them (17 · 17.2)', function () {
    Mail::fake();
    $setup = diagnosisTeam(peers: 2);
    $coLeader = $setup['peers'][0];
    $setup['team']->users()->updateExistingPivot($coLeader->id, ['is_leader' => true]);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class)
        ->set('organization_id', $setup['organization']->id)
        ->set('team_id', $setup['team']->id)
        ->assertSet('leaderIds', collect([$setup['leader'], $coLeader])->sortBy(fn ($user) => [$user->last_name, $user->first_name])->pluck('id')->all())
        ->assertSet('peers', [$setup['peers'][1]->id => true])
        ->call('sendInvitation')
        ->assertHasNoErrors();

    $main = MainDiagnosis::query()->sole();
    expect($main->leaderIds())->toEqualCanonicalizing([$setup['leader']->id, $coLeader->id])
        ->and($main->peers()->pluck('user_id')->all())->toBe([$setup['peers'][1]->id]);
    Mail::assertQueued(DiagnosisLeaderInvitationMail::class, 2);
});

it('lists the stage on the diagnoses list and filters by it', function () {
    $setup = diagnosisTeam();
    $invited = startMainDiagnosis($setup);
    $manual = Diagnosis::factory()->create(['name' => 'Kézi workshop']);
    actingAsAdmin($setup['admin']);

    Livewire::withQueryParams(['nezet' => 'lista'])->test(Index::class)
        ->assertSee($invited->diagnosis->name)
        ->assertSee('Meghívva')
        ->assertSee('Kézi workshop')
        ->set('filters.stage', MainDiagnosisStage::Invited->value)
        ->assertSee($invited->diagnosis->name)
        ->assertDontSee('Kézi workshop');
});

it('shows the organization\'s diagnoses on its tab', function () {
    $setup = diagnosisTeam();
    $main = startMainDiagnosis($setup, invite: false);
    actingAsAdmin($setup['admin']);

    Livewire::test(Diagnoses::class, ['organization' => $setup['organization']])
        ->assertSee($main->diagnosis->name)
        ->assertSee('Vázlat')
        ->assertSee(route('admin.main-diagnoses.create', ['szervezet' => $setup['organization']->id]), false);
});

it('lists the subdiagnoses and links a manual diagnosis to the main diagnosis', function () {
    $setup = diagnosisTeam();
    $main = startMainDiagnosis($setup);
    actingAsAdmin($setup['admin']);

    Livewire::test(DiagnosisForm::class)
        ->set('name', 'Interjú')
        ->set('organization_id', $setup['organization']->id)
        ->set('diagnosis_type_id', DiagnosisType::byKey('workshop')->id)
        ->set('parent_id', $main->diagnosis_id)
        ->call('save')
        ->assertHasNoErrors();

    Livewire::test(Subdiagnoses::class, ['diagnosis' => $main->diagnosis])->assertSee('Interjú');
});

it('does not offer the main diagnosis type for a manual diagnosis', function () {
    $setup = diagnosisTeam();
    actingAsAdmin($setup['admin']);

    Livewire::test(DiagnosisForm::class)
        ->set('name', 'Kézi')
        ->set('organization_id', $setup['organization']->id)
        ->set('diagnosis_type_id', DiagnosisType::byKey(DiagnosisType::MAIN)->id)
        ->call('save')
        ->assertHasErrors(['diagnosis_type_id']);
});

it('keeps guests and customers out of A1', function () {
    $setup = diagnosisTeam();

    $this->get(route('admin.main-diagnoses.create'))->assertRedirect(route('admin.login'));

    actingAsCustomer($setup['leader']);
    $this->get(route('admin.main-diagnoses.create'))->assertForbidden();
});

it('says only that it saved after the invitation, not that the invitation is still to send', function () {
    $setup = diagnosisTeam();
    $draft = startMainDiagnosis($setup, invite: false);
    actingAsAdmin($setup['admin']);

    Livewire::test(Form::class, ['diagnosis' => $draft->diagnosis])->call('saveDraft');
    expect(session('status'))->toBe(__('admin.main_diagnoses.saved_draft'));

    $invited = startMainDiagnosis($setup);

    Livewire::test(Form::class, ['diagnosis' => $invited->diagnosis])->call('saveDraft');
    expect(session('status'))->toBe('Elmentettük.');
});
