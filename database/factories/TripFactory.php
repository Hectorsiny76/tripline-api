<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\Package;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['COMPLETED', 'PENDING', 'CANCELLED'];

        return [
            'date' => $this->faker->dateTimeBetween('now', '1 month'),
            'total_price' => $this->faker->numberBetween(10000, 20000),
            'reference' => $this->faker->uuid(),
            'status' => $this->faker->randomElement($statuses),
            'token' => $this->faker->uuid(),
            'destination_id' => Destination::factory(),
            'package_id' => Package::factory(),
        ];
    }
}
