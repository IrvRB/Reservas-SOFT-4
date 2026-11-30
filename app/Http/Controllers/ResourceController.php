<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(): View
    {
        $resources = Resource::where('active', true)
            ->withCount(['timeSlots as available_slots' => function ($query): void {
                $query->available();
            }])
            ->orderBy('name')
            ->get();

        return view('resources.index', compact('resources'));
    }

    public function availability(Request $request): View
    {
        $filters = $request->validate([
            'resource_id' => ['nullable', 'integer', 'exists:resources,id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'start_time' => ['nullable', 'date_format:H:i'],
        ]);

        $slots = TimeSlot::query()
            ->with(['resource', 'activeReservation'])
            ->whereDate('date', '>=', today())
            ->when($filters['resource_id'] ?? null, fn ($query, int $resourceId) => $query->where('resource_id', $resourceId))
            ->when($filters['date'] ?? null, fn ($query, string $date) => $query->whereDate('date', $date))
            ->when($filters['start_time'] ?? null, function ($query, string $startTime): void {
                $query->whereTime('start_time', $startTime);
            })
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        $resources = Resource::where('active', true)->orderBy('name')->get();
        $dates = TimeSlot::whereDate('date', '>=', today())
            ->distinct()
            ->orderBy('date')
            ->pluck('date');

        return view('resources.availability', compact('slots', 'resources', 'dates', 'filters'));
    }
}
