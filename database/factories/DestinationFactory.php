<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\Operator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Destination>
 */
class DestinationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $difficulties = ['easy', 'medium', 'hard'];

        $activities = ['Buceo', 'Kayak', 'Cuevas costeras', 'Trekking', 'Supervivencia', 'Ríos', 'Desierto', 'Orientación', 'Campamento', 'Rappel', 'Cascadas', 'Cavernas', 'Alta montaña', 'Glaciar', 'Aclimatación'];

        return [
            'name' => $this->faker->word(),
            'slug' => $this->faker->word(),
            'duration_days' => $this->faker->numberBetween(5, 10),
            'difficulty' => $this->faker->randomElement($difficulties),
            'base_price' => $this->faker->randomFloat(2, 8, 14)*1000,
            'capacity' => $this->faker->numberBetween(1, 10),
            'operator_id' => Operator::factory(),
            'activities' => [
                0 => $this->faker->randomElement($activities),
                1 => $this->faker->randomElement($activities),
                2 => $this->faker->randomElement($activities),
            ],
        ];
    }
}
