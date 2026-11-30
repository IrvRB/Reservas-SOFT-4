<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Models\TimeSlot;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed eight or more slots per resource across two days.
     */
    public function run(): void
    {
        $dates = [today()->addDay()->toDateString(), today()->addDays(2)->toDateString()];
        $times = [
            ['09:00', '10:00'],
            ['10:00', '11:00'],
            ['11:00', '12:00'],
            ['12:00', '13:00'],
        ];

        foreach (Resource::all() as $resource) {
            foreach ($dates as $date) {
                foreach ($times as [$startTime, $endTime]) {
                    TimeSlot::firstOrCreate([
                        'resource_id' => $resource->id,
                        'date' => $date,
                        'start_time' => $startTime,
                    ], ['end_time' => $endTime]);
                }
            }
        }
    }
}
