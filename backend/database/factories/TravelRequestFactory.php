<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Enums\TravelRequestStatus;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TravelRequest>
 */
class TravelRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departure = $this->faker->dateTimeBetween('now', '+1 month');
        return [
            'user_id' => User::factory(),
            'requester_name' => function (array $attributes) {
                return User::find($attributes['user_id'])->name;
            },
            'destination' => $this->faker->city(),
            'departure_date' => $departure,
            'return_date' => $this->faker->dateTimeBetween($departure, '+2 months'),
            'status' => TravelRequestStatus::REQUESTED,
        ];
    }
}
