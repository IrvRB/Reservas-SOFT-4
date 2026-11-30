<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Resource;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed three demo reservations, including one already cancelled.
     */
    public function run(ReservationService $reservations): void
    {
        if (Reservation::exists()) {
            return;
        }

        $date = today()->addDay()->toDateString();
        $sala = Resource::where('name', 'Sala de asesorías')->firstOrFail();
        $laboratorio = Resource::where('name', 'Laboratorio de cómputo')->firstOrFail();

        $ana = User::where('email', 'ana.torres@reservas.test')->firstOrFail();
        $luis = User::where('email', 'luis.ramirez@reservas.test')->firstOrFail();
        $marta = User::where('email', 'marta.sanchez@reservas.test')->firstOrFail();

        $salaSlots = TimeSlot::where('resource_id', $sala->id)
            ->whereDate('date', $date)
            ->orderBy('start_time')
            ->get();
        $laboratorioSlots = TimeSlot::where('resource_id', $laboratorio->id)
            ->whereDate('date', $date)
            ->orderBy('start_time')
            ->get();

        $reservations->create([
            'candidate_name' => $ana->name,
            'user_id' => $ana->id,
            'slot_id' => $salaSlots->get(0)->id,
        ]);

        $cancelled = $reservations->create([
            'candidate_name' => $luis->name,
            'user_id' => $luis->id,
            'slot_id' => $salaSlots->get(1)->id,
        ]);
        $reservations->cancel($cancelled);

        $reservations->create([
            'candidate_name' => $marta->name,
            'user_id' => $marta->id,
            'slot_id' => $laboratorioSlots->get(0)->id,
        ]);
    }
}
