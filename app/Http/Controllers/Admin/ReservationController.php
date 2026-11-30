<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:'.Reservation::STATUS_ACTIVE.','.Reservation::STATUS_CANCELLED],
            'resource_id' => ['nullable', 'integer', 'exists:resources,id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $reservations = Reservation::query()
            ->with(['user', 'resource', 'slot'])
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['resource_id'] ?? null, fn ($query, int $resourceId) => $query->where('resource_id', $resourceId))
            ->when($filters['date'] ?? null, fn ($query, string $date) => $query->whereHas('slot', function ($slotQuery) use ($date): void {
                $slotQuery->whereDate('date', $date);
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $resources = Resource::orderBy('name')->get();

        return view('admin.reservations.index', compact('reservations', 'resources', 'filters'));
    }
}
