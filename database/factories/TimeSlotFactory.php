<?php

namespace Database\Factories;

use App\Models\Resource;
use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TimeSlot>
 */
class TimeSlotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startTime = fake()->unique()->randomElement(['09:00', '10:00', '11:00', '12:00', '15:00', '16:00']);

        return [
            'resource_id' => Resource::factory(),
            'date' => today()->addDays(fake()->numberBetween(1, 30))->toDateString(),
            'start_time' => $startTime,
            'end_time' => sprintf('%02d:00', (int) mb_substr($startTime, 0, 2) + 1),
        ];
    }
}
