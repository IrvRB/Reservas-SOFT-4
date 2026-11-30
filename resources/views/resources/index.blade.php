@inject('archivos', App\Services\ArchivoService::class)

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Recursos reservables') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($resources as $resource)
                    <article class="bg-white overflow-hidden app-card">
                        @if ($resource->image_key)
                            <img src="{{ $archivos->url($resource->image_key) }}" alt="{{ $resource->name }}" class="h-48 w-full object-cover">
                        @endif
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $resource->name }}</h3>
                            <p class="mt-2 text-sm text-gray-600">{{ $resource->description }}</p>
                            <p class="mt-4 text-sm text-gray-700">
                                {{ __('Franjas disponibles') }}: <strong>{{ $resource->available_slots }}</strong>
                            </p>
                            <a href="{{ route('resources.availability', ['resource_id' => $resource->id]) }}"
                               class="mt-4 inline-block rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                                {{ __('Ver disponibilidad') }}
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-gray-600">{{ __('No hay recursos activos.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
