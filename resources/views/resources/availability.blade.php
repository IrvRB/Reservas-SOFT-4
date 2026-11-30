<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Disponibilidad de horarios') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('resources.availability') }}" class="mb-6 rounded-lg bg-white p-5 shadow-sm">
                <div class="grid gap-4 md:grid-cols-4">
                    <div>
                        <x-input-label for="resource_id" :value="__('Recurso')" />
                        <select id="resource_id" name="resource_id" class="mt-1 w-full rounded-md border-gray-300">
                            <option value="">{{ __('Todos') }}</option>
                            @foreach ($resources as $resource)
                                <option value="{{ $resource->id }}" @selected(($filters['resource_id'] ?? null) == $resource->id)>{{ $resource->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="date" :value="__('Fecha')" />
                        <input id="date" type="date" name="date" value="{{ $filters['date'] ?? '' }}" class="mt-1 w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <x-input-label for="start_time" :value="__('Hora de inicio')" />
                        <select id="start_time" name="start_time" class="mt-1 w-full rounded-md border-gray-300">
                            <option value="">{{ __('Todas') }}</option>
                            @foreach (['09:00', '10:00', '11:00', '12:00'] as $time)
                                <option value="{{ $time }}" @selected(($filters['start_time'] ?? null) === $time)>{{ $time }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">{{ __('Filtrar') }}</button>
                    </div>
                </div>
            </form>

            <div class="overflow-hidden bg-white app-card">
                <table class="min-w-full text-sm">
                    <thead class="app-table-head">
                        <tr>
                            <th class="px-4 py-3">{{ __('Recurso') }}</th>
                            <th class="px-4 py-3">{{ __('Fecha') }}</th>
                            <th class="px-4 py-3">{{ __('Franja') }}</th>
                            <th class="px-4 py-3">{{ __('Estado') }}</th>
                            <th class="px-4 py-3">{{ __('Acción') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($slots as $slot)
                            <tr class="border-t border-blue-100">
                                <td class="px-4 py-3">{{ $slot->resource->name }}</td>
                                <td class="px-4 py-3">{{ $slot->date->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3">{{ mb_substr($slot->start_time, 0, 5) }} – {{ mb_substr($slot->end_time, 0, 5) }}</td>
                                <td class="px-4 py-3">
                                    @if ($slot->activeReservation)
                                        <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-100">{{ __('Reservado') }} · {{ $slot->activeReservation->folio }}</span>
                                    @else
                                        <span class="app-badge-active">{{ __('Disponible') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @unless ($slot->activeReservation)
                                        <a href="{{ route('reservations.create', $slot) }}" class="text-blue-600 hover:underline">{{ __('Reservar') }}</a>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('No hay franjas para los filtros elegidos.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
