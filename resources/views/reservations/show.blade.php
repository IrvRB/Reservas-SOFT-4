<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Detalle de la reserva') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 app-card">
                <p class="text-sm uppercase tracking-wide text-gray-500">{{ __('Folio') }}</p>
                <p class="text-2xl font-semibold text-blue-700">{{ $reservation->folio }}</p>

                <p class="mt-4">
                    @if ($reservation->isActive())
                        <span class="app-badge-active">{{ __('Activa') }}</span>
                    @else
                        <span class="app-badge-cancelled">{{ __('Cancelada') }}</span>
                    @endif
                </p>

                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase text-gray-500">{{ __('Solicitante') }}</dt>
                        <dd class="text-gray-900">{{ $reservation->candidate_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-gray-500">{{ __('Recurso') }}</dt>
                        <dd class="text-gray-900">{{ $reservation->resource->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-gray-500">{{ __('Fecha y hora') }}</dt>
                        <dd class="text-gray-900">{{ $reservation->slot->label() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-gray-500">{{ __('Registrada por') }}</dt>
                        <dd class="text-gray-900">{{ $reservation->user->name }}</dd>
                    </div>
                </dl>

                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($receiptUrl)
                        <a href="{{ $receiptUrl }}" target="_blank" rel="noopener" class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                            {{ __('Descargar comprobante (PDF en S3)') }}
                        </a>
                    @endif

                    @can('cancel', $reservation)
                        <form method="POST" action="{{ route('reservations.cancel', $reservation) }}"
                              onsubmit="return confirm('{{ __('¿Cancelar esta reserva? La franja quedará libre.') }}');">
                            @csrf
                            <button type="submit" class="rounded bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-700">
                                {{ __('Cancelar reserva') }}
                            </button>
                        </form>
                    @endcan

                    <a href="{{ route('reservations.mine') }}" class="rounded px-4 py-2 text-sm text-gray-700 hover:bg-slate-50">{{ __('Volver a mis reservas') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
