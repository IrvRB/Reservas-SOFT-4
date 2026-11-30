<?php

namespace App\Services;

use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;

class ComprobanteService
{
    public function __construct(private ArchivoService $archivos) {}

    public function generate(Reservation $reservation): string
    {
        $reservation->loadMissing(['resource', 'slot', 'user']);

        $pdf = Pdf::loadView('pdf.comprobante', ['reservation' => $reservation])
            ->setPaper('a4', 'portrait');

        $key = 'comprobantes/'.$reservation->folio.'.pdf';

        return $this->archivos->put($key, $pdf->output(), 'application/pdf');
    }
}
