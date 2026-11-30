<?php

namespace App\Services;

use App\Exceptions\SlotAlreadyReservedException;
use App\Models\Reservation;
use App\Models\TimeSlot;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservationService
{
    public function __construct(private ComprobanteService $comprobantes) {}

    /**
     * @param  array{candidate_name: string, user_id: int, slot_id: int}  $data
     */
    public function create(array $data): Reservation
    {
        return DB::transaction(function () use ($data): Reservation {
            $slot = TimeSlot::whereKey($data['slot_id'])->lockForUpdate()->firstOrFail();

            if (Reservation::where('slot_id', $slot->id)->active()->exists()) {
                throw new SlotAlreadyReservedException;
            }

            if ($slot->date->isBefore(today())) {
                throw new \InvalidArgumentException('No se puede reservar una fecha que ya pasó.');
            }

            try {
                $reservation = Reservation::create([
                    'folio' => $this->generateFolio(),
                    'user_id' => $data['user_id'],
                    'candidate_name' => $data['candidate_name'],
                    'resource_id' => $slot->resource_id,
                    'slot_id' => $slot->id,
                    'status' => Reservation::STATUS_ACTIVE,
                    'active_slot_id' => $slot->id,
                ]);

                $reservation->receipt_key = $this->comprobantes->generate($reservation);
                $reservation->save();

                return $reservation;
            } catch (UniqueConstraintViolationException $exception) {
                throw new SlotAlreadyReservedException(previous: $exception);
            }
        }, 3);
    }

    public function cancel(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation): Reservation {
            $locked = Reservation::whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isActive()) {
                return $locked;
            }

            $locked->update([
                'status' => Reservation::STATUS_CANCELLED,
                'active_slot_id' => null,
                'cancelled_at' => now(),
            ]);

            return $locked;
        });
    }

    private function generateFolio(): string
    {
        return sprintf('RES-%s-%s', now()->format('Ymd'), Str::upper(Str::random(6)));
    }
}
