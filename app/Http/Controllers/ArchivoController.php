<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\ArchivoService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ArchivoController extends Controller
{
    public function show(string $path, ArchivoService $archivos): Response
    {
        if (! str_starts_with($path, 'imagenes/') && ! str_starts_with($path, 'comprobantes/')) {
            abort(404);
        }

        if (str_starts_with($path, 'comprobantes/')) {
            $reservation = Reservation::where('receipt_key', $path)->firstOrFail();
            Gate::authorize('view', $reservation);
        }

        abort_unless($archivos->disk()->exists($path), 404);

        return $archivos->disk()->response($path, basename($path), [
            'Content-Disposition' => 'inline',
        ]);
    }
}
