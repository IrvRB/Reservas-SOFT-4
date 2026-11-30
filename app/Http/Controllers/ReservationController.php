<?php

namespace App\Http\Controllers;

use App\Exceptions\SlotAlreadyReservedException;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\TimeSlot;
use App\Services\ArchivoService;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function create(TimeSlot $slot): View|RedirectResponse
    {
        if ($slot->date->isBefore(today()) || $slot->activeReservation()->exists()) {
            return redirect()->route('resources.availability')
                ->with('error', 'Ese horario ya no está disponible.');
        }

        $slot->load('resource');

        return view('reservations.create', compact('slot'));
    }

    public function store(StoreReservationRequest $request, ReservationService $reservations): RedirectResponse
    {
        try {
            $reservation = $reservations->create([
                'candidate_name' => $request->validated('candidate_name'),
                'user_id' => $request->user()->id,
                'slot_id' => $request->integer('slot_id'),
            ]);
        } catch (SlotAlreadyReservedException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('reservations.show', $reservation)
            ->with('status', 'Reserva confirmada. Guarda tu folio.');
    }

    public function show(Reservation $reservation, ArchivoService $archivos): View
    {
        Gate::authorize('view', $reservation);

        $reservation->load(['resource', 'slot', 'user']);
        $receiptUrl = $reservation->receipt_key === null
            ? null
            : $archivos->url($reservation->receipt_key);

        return view('reservations.show', compact('reservation', 'receiptUrl'));
    }

    public function mine(ArchivoService $archivos): View
    {
        $reservations = Reservation::whereBelongsTo(auth()->user())
            ->with(['resource', 'slot', 'user'])
            ->latest()
            ->paginate(10);

        $drawerItems = $reservations->getCollection()
            ->map(fn (Reservation $reservation): array => [
                'folio' => $reservation->folio,
                'status' => $reservation->isActive() ? __('Activa') : __('Cancelada'),
                'isActive' => $reservation->isActive(),
                'candidateName' => $reservation->candidate_name,
                'resourceName' => $reservation->resource->name,
                'slotLabel' => $reservation->slot->label(),
                'registeredBy' => $reservation->user->name,
                'cancelledAt' => $reservation->cancelled_at?->translatedFormat('d M Y H:i'),
                'receiptUrl' => $reservation->receipt_key === null
                    ? null
                    : $archivos->url($reservation->receipt_key),
                'cancelUrl' => route('reservations.cancel', $reservation),
                'canCancel' => Gate::allows('cancel', $reservation),
            ])
            ->all();

        return view('reservations.mine', compact('reservations', 'drawerItems'));
    }

    public function cancel(Reservation $reservation, ReservationService $reservations): RedirectResponse
    {
        Gate::authorize('cancel', $reservation);

        $reservations->cancel($reservation);

        return back()->with('status', 'La reserva se canceló y la franja volvió a estar disponible.');
    }
}
