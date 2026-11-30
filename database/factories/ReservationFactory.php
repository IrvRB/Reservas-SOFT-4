<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\Resource;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'folio' => 'RES-'.fake()->unique()->numerify('########'),
            'user_id' => User::factory(),
            'candidate_name' => fake()->name(),
            'resource_id' => Resource::factory(),
            'slot_id' => TimeSlot::factory(),
            'status' => Reservation::STATUS_ACTIVE,
            'receipt_key' => null,
        ];
    }
}
