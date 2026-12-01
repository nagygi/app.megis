<?php

namespace Database\Factories;

use App\Enums\MainDiagnosisStage;
use App\Enums\MainDiagnosisSubject;
use App\Enums\ParticipantRole;
use App\Models\Diagnosis;
use App\Models\MainDiagnosis;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Bare rows for lists, with one leader; tests of the flow start diagnoses
 * through the service.
 *
 * @extends Factory<MainDiagnosis>
 */
class MainDiagnosisFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'diagnosis_id' => Diagnosis::factory()->ofType('main'),
            'subject' => MainDiagnosisSubject::Team,
            'product_key' => Product::FULL,
            'product_name' => 'Teljes',
            'stage' => MainDiagnosisStage::Draft,
            'starts_on' => today()->addWeek(),
            'publishes_on' => today()->addWeeks(7),
            'show_peer_quotes' => true,
        ];
    }

    /**
     * A new user leads it unless leaders are given (17 · 17.2).
     */
    public function configure(): static
    {
        return $this->afterCreating(function (MainDiagnosis $main): void {
            if (! $main->participants()->where('role', ParticipantRole::Leader)->exists()) {
                $main->participants()->create(['user_id' => User::factory()->create()->id, 'role' => ParticipantRole::Leader]);
            }
        });
    }

    /**
     * These users lead it instead of the new one (configure() runs first).
     *
     * @param  User|list<User>  $leaders
     */
    public function ledBy(User|array $leaders): static
    {
        return $this->afterCreating(function (MainDiagnosis $main) use ($leaders): void {
            $main->participants()->where('role', ParticipantRole::Leader)->delete();

            foreach (is_array($leaders) ? $leaders : [$leaders] as $leader) {
                $main->participants()->create(['user_id' => $leader->id, 'role' => ParticipantRole::Leader]);
            }
        });
    }
}
