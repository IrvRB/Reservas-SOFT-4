<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="app-label">Panel principal</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900 leading-tight">
                    {{ __('Sistema de reservaciones y citas') }}
                </h2>
            </div>
            <span class="rounded-full bg-blue-100/80 px-4 py-2 text-sm font-semibold text-blue-800 ring-1 ring-inset ring-blue-200">
                {{ __('Hola') }}, {{ Auth::user()->name }}
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Carrusel estático de reservas ya registradas --}}
            <section
                x-data="{
                    scrollBy(amount) {
                        this.$refs.track.scrollBy({ left: amount, behavior: 'smooth' });
                    }
                }"
                class="mb-12 rounded-3xl border border-white/80 bg-white/60 p-6 shadow-sm backdrop-blur-sm sm:p-8"
            >
                <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="app-label">Actividad reciente</p>
                        <h3 class="mt-1 text-2xl font-bold text-slate-900">{{ __('Tus reservas') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Un vistazo rápido a las citas que ya registraste.') }}</p>
                    </div>
                    <div class="hidden gap-2 sm:flex">
                        <button type="button" @click="scrollBy(-350)" aria-label="{{ __('Reserva anterior') }}"
                                class="grid h-10 w-10 place-items-center rounded-xl border border-blue-100 bg-white text-blue-600 shadow-sm transition hover:bg-blue-50">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button" @click="scrollBy(350)" aria-label="{{ __('Reserva siguiente') }}"
                                class="grid h-10 w-10 place-items-center rounded-xl border border-blue-100 bg-white text-blue-600 shadow-sm transition hover:bg-blue-50">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div x-ref="track" class="-mx-1 flex snap-x snap-mandatory gap-5 overflow-x-auto px-1 pb-4 scroll-smooth">
                    @forelse ($reservations as $reservation)
                        <article class="app-card app-card-hover min-w-[280px] max-w-[320px] snap-start overflow-hidden p-5 sm:min-w-[320px]">
                            <div class="-mx-5 -mt-5 mb-5 h-1.5 bg-gradient-to-r from-blue-600 via-blue-400 to-blue-200"></div>

                            <div class="flex items-start justify-between gap-3">
                                <span class="app-label">{{ __('Folio') }}</span>
                                @if ($reservation->isActive())
                                    <span class="app-badge-active">{{ __('Activa') }}</span>
                                @else
                                    <span class="app-badge-cancelled">{{ __('Cancelada') }}</span>
                                @endif
                            </div>

                            <p class="mt-2 text-lg font-bold tracking-tight text-blue-700">{{ $reservation->folio }}</p>

                            <div class="mt-4 space-y-2 text-sm">
                                <p class="flex items-start gap-2 text-slate-600">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm12 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm12 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span>{{ $reservation->resource->name }}</span>
                                </p>
                                <p class="flex items-start gap-2 text-slate-600">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $reservation->slot->label() }}</span>
                                </p>
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-blue-100 pt-4">
                                <span class="text-xs text-slate-400">{{ $reservation->created_at->diffForHumans() }}</span>
                                <a href="{{ route('reservations.show', $reservation) }}" class="app-btn-soft !px-3 !py-1.5">
                                    {{ __('Ver detalle') }}
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="app-card flex min-h-[180px] w-full items-center justify-center p-8 text-center text-sm text-slate-500">
                            {{ __('Aún no tienes reservas. Usa la tarjeta de disponibilidad para agendar tu primera cita.') }}
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Dos tarjetas grandes de acceso rápido --}}
            <section class="grid gap-6 lg:grid-cols-2">
                <a href="{{ route('resources.index') }}" class="app-card app-card-hover group relative overflow-hidden bg-gradient-to-br from-white via-white to-blue-50 p-8">
                    <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-blue-200/80 blur-3xl transition group-hover:bg-blue-300/70"></div>
                    <div class="relative">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/30">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3m4-16h8v4H7V5zm0 8h8v4H7v-4z" />
                            </svg>
                        </span>
                        <p class="app-label mt-6">{{ __('Explora') }}</p>
                        <h3 class="mt-1 text-2xl font-bold text-slate-900">{{ __('Recursos') }}</h3>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-500">
                            {{ __('Conoce los espacios reservables, sus descripciones y las imágenes almacenadas en la nube.') }}
                        </p>
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-blue-700">
                            {{ __('Ver recursos') }}
                            <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7-7 7M3 12h18" />
                            </svg>
                        </span>
                    </div>
                </a>

                <a href="{{ route('resources.availability') }}" class="app-card app-card-hover group relative overflow-hidden bg-gradient-to-br from-white via-white to-blue-50 p-8">
                    <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-blue-200/80 blur-3xl transition group-hover:bg-blue-300/70"></div>
                    <div class="relative">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/30">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <p class="app-label mt-6">{{ __('Agenda') }}</p>
                        <h3 class="mt-1 text-2xl font-bold text-slate-900">{{ __('Disponibilidad') }}</h3>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-500">
                            {{ __('Filtra por recurso, fecha y franja horaria para elegir tu próximo horario sin conflictos.') }}
                        </p>
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-blue-700">
                            {{ __('Consultar horarios') }}
                            <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7-7 7M3 12h18" />
                            </svg>
                        </span>
                    </div>
                </a>
            </section>
        </div>
    </div>
</x-app-layout>
