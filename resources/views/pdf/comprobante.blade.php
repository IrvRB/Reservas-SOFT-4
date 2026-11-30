<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Comprobante {{ $reservation->folio }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #111827; font-size: 12px; }
        h1 { color: #3730a3; font-size: 22px; margin-bottom: 4px; }
        .folio { font-size: 18px; font-weight: bold; letter-spacing: 1px; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; width: 35%; }
        .footer { margin-top: 32px; color: #6b7280; font-size: 10px; }
    </style>
</head>
<body>
    <h1>Sistema de reservaciones y citas</h1>
    <p>Comprobante de reserva · SOFT-04</p>

    <p class="folio">Folio: {{ $reservation->folio }}</p>

    <table>
        <tr><th>Solicitante</th><td>{{ $reservation->candidate_name }}</td></tr>
        <tr><th>Recurso</th><td>{{ $reservation->resource->name }}</td></tr>
        <tr><th>Fecha</th><td>{{ $reservation->slot->date->translatedFormat('d \d\e F \d\e Y') }}</td></tr>
        <tr><th>Franja horaria</th><td>{{ mb_substr($reservation->slot->start_time, 0, 5) }} – {{ mb_substr($reservation->slot->end_time, 0, 5) }}</td></tr>
        <tr><th>Estado al emitirse</th><td>{{ ucfirst($reservation->status) }}</td></tr>
        <tr><th>Fecha de emisión</th><td>{{ now()->format('d/m/Y H:i') }}</td></tr>
    </table>

    <p class="footer">
        Documento generado automáticamente por la aplicación Laravel. El archivo original está almacenado en Amazon S3
        bajo la clave {{ $reservation->receipt_key ?? 'comprobantes/'.$reservation->folio.'.pdf' }}.
    </p>
</body>
</html>
