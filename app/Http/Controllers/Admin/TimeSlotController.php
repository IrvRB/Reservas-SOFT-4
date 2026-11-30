<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimeSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'resource_id' => ['required', 'integer', 'exists:resources,id'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ], [
            'end_time.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);

        TimeSlot::create($validated);

        return back()->with('status', 'Franja horaria agregada correctamente.');
    }
}
