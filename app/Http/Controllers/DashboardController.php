<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $reservations = Reservation::whereBelongsTo(auth()->user())
            ->with(['resource', 'slot'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact('reservations'));
    }
}
