<?php

use App\Enums\DiagnosisStep;
use App\Enums\MainDiagnosisStage;
use App\Enums\StepMark;
use App\Exceptions\DiagnosisException;
use App\Livewire\Client\Diagnosis\OrganizationValues;
use App\Models\MainDiagnosis;
use App\Models\Membership;
use App\Models\User;
use App\Services\MainDiagnoses\ExperienceService;
use App\Services\MainDiagnoses\MainDiagnosisService;
use App\Services\MainDiagnoses\StepProgress;
use App\Services\MainDiagnoses\ValueConsensus;
use App\Services\Organizations\OrganizationValueSetService;
use Livewire\Livewire;

/**
 * Two co-founders, both "szervezet vezetője", lead the team's diagnosis (17 · 17.2).
 *
 * @return array{0: array<string, mixed>, 1: MainDiagnosis, 2: User}
 */
function coFoundedDiagnosis(): array
{
    $setup = diagnosisTeam(peers: 2);
    $coFounder = $setup['peers'][0];
    Membership::query()->whereBelongsTo($setup['organization'])->where('user_id', $coFounder->id)->update(['is_organization_leader' => true]);
    $main = startMainDiagnosis($setup, overrides: ['leader_ids' => [$setup['leader']->id, $coFounder->id]]);

    return [$setup, $main, $coFounder];
}

/**
 * Every step but the shared ones done by a leader (23 · 23.3).
 */
function finishOwnSteps(MainDiagnosis $main, User $leader): void
{
    confirmOwnValues($leader);
    $version = app(OrganizationValueSetService::class)->forOrganization($main->diagnosis->organization)->latestVersion;
    $rows = app(ExperienceService::class)->rows($version->snapshot);
    app(ExperienceService::class)->submit($main, $leader, $version, collect($rows)->mapWithKeys(fn ($row) => [$row['key'] => '4'])->all());
    $main->stepMarks()->create(['user_id' => $leader->id, 'step' => 'processes', 'mark' => StepMark::Skipped]);
}

function stepDone(MainDiagnosis $main, User $leader, DiagnosisStep $step): bool
{
    return app(StepProgress::class)->forLeader($main->refresh(), $leader)->get($step)->done;
}

it('asks each organization leader among the leaders to approve the values and the brand apart (08 · 8.6)', function () {
    [$setup, $main, $coFounder] = coFoundedDiagnosis();
    $consensus = app(ValueConsensus::class);

    expect($consensus->isRequired($main))->toBeTrue()
        ->and(stepDone($main, $setup['leader'], DiagnosisStep::OrganizationValues))->toBeFalse();

    $consensus->approve($main, $setup['leader'], DiagnosisStep::OrganizationValues);

    $state = app(StepProgress::class)->forLeader($main->refresh(), $setup['leader'])->get(DiagnosisStep::OrganizationValues);
    expect($state->done)->toBeTrue()
        ->and($state->awaiting)->toBe([$coFounder->name])
        ->and(stepDone($main, $coFounder, DiagnosisStep::OrganizationValues))->toBeFalse()
        ->and(stepDone($main, $setup['leader'], DiagnosisStep::Brand))->toBeFalse();

    $consensus->approve($main, $coFounder, DiagnosisStep::OrganizationValues);

    expect(stepDone($main, $coFounder, DiagnosisStep::OrganizationValues))->toBeTrue()
        ->and(app(StepProgress::class)->forLeader($main, $setup['leader'])->get(DiagnosisStep::OrganizationValues)->awaiting)->toBe([]);
});

it('asks everyone again when anyone changes what was approved, and the brand apart from the values', function () {
    [$setup, $main, $coFounder] = coFoundedDiagnosis();
    $consensus = app(ValueConsensus::class);
    $valueSets = app(OrganizationValueSetService::class);

    foreach ([$setup['leader'], $coFounder] as $leader) {
        $consensus->approve($main, $leader, DiagnosisStep::OrganizationValues);
        $consensus->approve($main, $leader, DiagnosisStep::Brand);
    }

    // The co-founder rewrites the brand: only the brand is asked again.
    $set = $valueSets->forOrganization($setup['organization']);
    $valueSets->saveBrand($set, ['purpose' => 'Új miért', 'value_proposition' => $set->value_proposition, 'impact' => $set->impact]);

    expect(stepDone($main, $setup['leader'], DiagnosisStep::Brand))->toBeFalse()
        ->and(stepDone($main, $coFounder, DiagnosisStep::Brand))->toBeFalse()
        ->and(stepDone($main, $setup['leader'], DiagnosisStep::OrganizationValues))->toBeTrue();

    // The admin changes a value on the organization's tab (08 · 8.5): the values are asked again.
    $items = $set->refresh()->items()->get()->map(fn ($item) => [...$item->only(['key', 'value_id', 'source_version_id', 'name', 'meaning', 'non_meaning', 'low_example', 'high_example', 'example'])])->all();
    $items[0]['high_example'] = 'Egészen másképp';
    $valueSets->save($set, $items, ['purpose' => $set->purpose, 'value_proposition' => $set->value_proposition, 'impact' => $set->impact]);

    expect(stepDone($main, $setup['leader'], DiagnosisStep::OrganizationValues))->toBeFalse()
        ->and(stepDone($main, $coFounder, DiagnosisStep::OrganizationValues))->toBeFalse();
});

it('starts only once both organization leaders approved (23 · 23.4)', function () {
    [$setup, $main, $coFounder] = coFoundedDiagnosis();
    $consensus = app(ValueConsensus::class);
    $service = app(MainDiagnosisService::class);

    foreach ([$setup['leader'], $coFounder] as $leader) {
        finishOwnSteps($main, $leader);
    }

    foreach (ValueConsensus::STEPS as $step) {
        $consensus->approve($main, $setup['leader'], $step);
    }

    expect(fn () => $service->start($main->refresh(), $setup['leader']))->toThrow(DiagnosisException::class, $coFounder->name);

    foreach (ValueConsensus::STEPS as $step) {
        $consensus->approve($main, $coFounder, $step);
    }

    $service->start($main->refresh(), $coFounder);

    expect($main->refresh()->stage)->toBe(MainDiagnosisStage::Running);
});

it('keeps one organization leader\'s "Tovább" as it was, the other leader reading (17 · 17.3)', function () {
    $setup = diagnosisTeam(peers: 2);
    $coLeader = $setup['peers'][0];
    $main = startMainDiagnosis($setup, overrides: ['leader_ids' => [$setup['leader']->id, $coLeader->id]]);

    expect(app(ValueConsensus::class)->isRequired($main))->toBeFalse()
        ->and(stepDone($main, $setup['leader'], DiagnosisStep::OrganizationValues))->toBeTrue();
});

it('approves with "Jóváhagyom" on V3 and shows who still has to (08 · 8.6)', function () {
    [$setup, $main, $coFounder] = coFoundedDiagnosis();
    actingAsCustomer($setup['leader']);
    $params = ['organization' => $setup['organization'], 'diagnosis' => $main->diagnosis];

    Livewire::test(OrganizationValues::class, $params)
        ->assertSee('Közös jóváhagyás')
        ->assertSee($coFounder->name.' · még nem hagyta jóvá')
        ->assertSee('Jóváhagyom')
        ->call('next')
        ->assertHasNoErrors();

    expect(app(ValueConsensus::class)->hasApproved($main->refresh(), $setup['leader'], DiagnosisStep::OrganizationValues))->toBeTrue();

    Livewire::test(OrganizationValues::class, $params)
        ->assertSee($setup['leader']->name.' (te) · jóváhagyta')
        ->assertDontSee('Jóváhagyom');
});
