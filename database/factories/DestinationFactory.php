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

        $imagesUrls = ["url('../assets/espiritu santo.jpg')", "url('../assets/lacandon-wingsuit.png')", "url('../assets/ZONA-DEL-SILENCIO.jpg')", "url('../assets/huasteca.jpg')", "url('../assets/MontaÃ±a.jpg')"];

        $destinationsSlugs = ["espiritu-santo", 'selva-lacandona', 'zona-silencio', 'huasteca-potosina', 'pico-orizaba'];

        $difficulties = ['easy', 'medium', 'hard'];

        $activities = ['Buceo', 'Kayak', 'Cuevas costeras', 'Trekking', 'Supervivencia', 'Ríos', 'Desierto', 'Orientación', 'Campamento', 'Rappel', 'Cascadas', 'Cavernas', 'Alta montaña', 'Glaciar', 'Aclimatación'];

        return [
            'name' => $this->faker->word(),
            'slug' => $this->faker->unique()->randomElement($destinationsSlugs),
            'region' => $this->faker->word(),
            'description' => $this->faker->sentence(),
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
            'dates' => [
                0 => $this->faker->dateTimeBetween('now', '1 month'),
                1 => $this->faker->dateTimeBetween('now', '1 month'),
                2 => $this->faker->dateTimeBetween('now', '1 month'),
                3 => $this->faker->dateTimeBetween('now', '1 month'),
            ],
            'image' => $this->faker->unique()->randomElement($imagesUrls),
        ];
    }
}
