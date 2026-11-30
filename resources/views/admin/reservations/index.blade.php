<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Panel de administración') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 rounded-lg bg-white p-5 shadow-sm">
                <h3 class="mb-4 font-semibold text-gray-800">{{ __('Filtrar reservas') }}</h3>
                <form method="GET" action="{{ route('admin.reservations.index') }}" class="grid gap-4 md:grid-cols-4">
                    <div>
                        <x-input-label for="status" :value="__('Estado')" />
                        <select id="status" name="status" class="mt-1 w-full rounded-md border-gray-300">
                            <option value="">{{ __('Todos') }}</option>
                            <option value="activa" @selected(($filters['status'] ?? null) === 'activa')>{{ __('Activa') }}</option>
                            <option value="cancelada" @selected(($filters['status'] ?? null) === 'cancelada')>{{ __('Cancelada') }}</option>
                        </select>
                    </div>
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
                    <div class="flex items-end">
                        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">{{ __('Filtrar') }}</button>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden bg-white app-card">
                <table class="min-w-full text-sm">
                    <thead class="app-table-head">
                        <tr>
                            <th class="px-4 py-3">{{ __('Folio') }}</th>
                            <th class="px-4 py-3">{{ __('Solicitante') }}</th>
                            <th class="px-4 py-3">{{ __('Recurso') }}</th>
                            <th class="px-4 py-3">{{ __('Fecha y hora') }}</th>
                            <th class="px-4 py-3">{{ __('Estado') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservations as $reservation)
                            <tr class="border-t border-blue-100">
                                <td class="px-4 py-3">
                                    <a href="{{ route('reservations.show', $reservation) }}" class="text-blue-600 hover:underline">{{ $reservation->folio }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $reservation->candidate_name }}<br><span class="text-xs text-gray-500">{{ $reservation->user->email }}</span></td>
                                <td class="px-4 py-3">{{ $reservation->resource->name }}</td>
                                <td class="px-4 py-3">{{ $reservation->slot->label() }}</td>
                                <td class="px-4 py-3">
                                    @if ($reservation->isActive())
                                        <span class="app-badge-active">{{ __('Activa') }}</span>
                                    @else
                                        <span class="app-badge-cancelled">{{ __('Cancelada') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('No hay reservas con esos filtros.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $reservations->links() }}</div>

            <div class="mt-10 rounded-lg bg-white p-5 shadow-sm">
                <h3 class="mb-4 font-semibold text-gray-800">{{ __('Agregar franja horaria') }}</h3>
                <form method="POST" action="{{ route('admin.slots.store') }}" class="grid gap-4 md:grid-cols-5">
                    @csrf
                    <div>
                        <x-input-label for="resource_id_new" :value="__('Recurso')" />
                        <select id="resource_id_new" name="resource_id" class="mt-1 w-full rounded-md border-gray-300" required>
                            @foreach ($resources as $resource)
                                <option value="{{ $resource->id }}">{{ $resource->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="new_date" :value="__('Fecha')" />
                        <input id="new_date" type="date" name="date" value="{{ old('date') }}" class="mt-1 w-full rounded-md border-gray-300" required>
                    </div>
                    <div>
                        <x-input-label for="start_time" :value="__('Inicio')" />
                        <input id="start_time" type="time" name="start_time" value="{{ old('start_time', '09:00') }}" class="mt-1 w-full rounded-md border-gray-300" required>
                    </div>
                    <div>
                        <x-input-label for="end_time" :value="__('Fin')" />
                        <input id="end_time" type="time" name="end_time" value="{{ old('end_time', '10:00') }}" class="mt-1 w-full rounded-md border-gray-300" required>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">{{ __('Agregar') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
