<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="app-label">{{ __('Historial') }}</p>
            <h2 class="mt-1 text-xl font-bold text-slate-900 leading-tight">{{ __('Mis reservas') }}</h2>
        </div>
    </x-slot>

    <script>
        function reservationDrawer() {
            return {
                items: @js($drawerItems),
                selected: null,
                open(index) { this.selected = this.items[index]; },
                close() { this.selected = null; },
            };
        }
    </script>

    <div x-data="reservationDrawer()" @keydown.escape.window="close()" class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="app-card overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="app-table-head">
                        <tr>
                            <th class="px-4 py-3">{{ __('Folio') }}</th>
                            <th class="px-4 py-3">{{ __('Recurso') }}</th>
                            <th class="px-4 py-3">{{ __('Fecha y hora') }}</th>
                            <th class="px-4 py-3">{{ __('Estado') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Detalle') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservations as $reservation)
                            <tr class="border-t border-blue-100 transition hover:bg-blue-50/40">
                                <td class="app-table-cell font-semibold text-blue-700">{{ $reservation->folio }}</td>
                                <td class="app-table-cell">{{ $reservation->resource->name }}</td>
                                <td class="app-table-cell">{{ $reservation->slot->label() }}</td>
                                <td class="app-table-cell">
                                    @if ($reservation->isActive())
                                        <span class="app-badge-active">{{ __('Activa') }}</span>
                                    @else
                                        <span class="app-badge-cancelled">{{ __('Cancelada') }}</span>
                                    @endif
                                </td>
                                <td class="app-table-cell text-right">
                                    <button type="button" @click="open({{ $loop->index }})" class="app-btn-soft !px-3 !py-1.5">
                                        {{ __('Detalles') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                    {{ __('Aún no tienes reservas.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $reservations->links() }}</div>
        </div>

        <!-- Drawer lateral de detalle -->
        <div x-show="selected" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-50 flex justify-end">
            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="close()" aria-hidden="true"></div>

            <aside
                role="dialog"
                aria-modal="true"
                aria-label="{{ __('Detalle de la reserva') }}"
                x-show="selected"
                x-transition:enter="transform transition duration-300 ease-out"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition duration-200 ease-in"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="relative h-full w-full max-w-md overflow-y-auto border-l border-blue-200 bg-white p-6 shadow-2xl sm:p-8"
            >
                <template x-if="selected">
                    <div>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="app-label">{{ __('Detalle de la reserva') }}</p>
                                <h3 class="mt-1 text-2xl font-bold text-slate-900" x-text="selected.folio"></h3>
                            </div>
                            <button type="button" @click="close()" aria-label="{{ __('Cerrar detalle') }}"
                                    class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="mt-5">
                            <span x-show="selected.isActive" class="app-badge-active">{{ __('Activa') }}</span>
                            <span x-show="! selected.isActive" class="app-badge-cancelled">{{ __('Cancelada') }}</span>
                        </div>

                        <dl class="app-surface mt-6 space-y-4 p-5">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-blue-600">{{ __('Recurso') }}</dt>
                                <dd class="mt-1 text-sm font-medium text-slate-800" x-text="selected.resourceName"></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-blue-600">{{ __('Fecha y hora') }}</dt>
                                <dd class="mt-1 text-sm font-medium text-slate-800" x-text="selected.slotLabel"></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-blue-600">{{ __('Solicitante') }}</dt>
                                <dd class="mt-1 text-sm font-medium text-slate-800" x-text="selected.candidateName"></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-blue-600">{{ __('Registrado por') }}</dt>
                                <dd class="mt-1 text-sm font-medium text-slate-800" x-text="selected.registeredBy"></dd>
                            </div>
                            <div x-show="selected.cancelledAt">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-blue-600">{{ __('Cancelada el') }}</dt>
                                <dd class="mt-1 text-sm font-medium text-slate-800" x-text="selected.cancelledAt"></dd>
                            </div>
                        </dl>

                        <div class="mt-6 flex flex-col gap-3">
                            <a x-show="selected.receiptUrl" :href="selected.receiptUrl"
                               class="app-btn-primary" target="_blank" rel="noopener">
                                {{ __('Descargar comprobante') }}
                            </a>

                            <form x-show="selected.canCancel" method="POST" :action="selected.cancelUrl">
                                @csrf
                                <button type="submit" class="app-btn w-full border border-red-200 bg-white text-red-600 hover:bg-red-50">
                                    {{ __('Cancelar reserva') }}
                                </button>
                            </form>

                            <button type="button" @click="close()"
                                    class="app-btn w-full border border-blue-100 bg-white text-slate-600 hover:bg-blue-50">
                                {{ __('Cerrar') }}
                            </button>
                        </div>
                    </div>
                </template>
            </aside>
        </div>
    </div>
</x-app-layout>
