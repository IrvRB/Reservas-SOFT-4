<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Confirmar reserva') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 app-card">
                <dl class="mb-6 grid gap-3 rounded-lg bg-blue-50/60 p-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase text-gray-500">{{ __('Recurso') }}</dt>
                        <dd class="font-medium text-gray-900">{{ $slot->resource->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-gray-500">{{ __('Fecha y hora') }}</dt>
                        <dd class="font-medium text-gray-900">{{ $slot->label() }}</dd>
                    </div>
                </dl>

                <form method="POST" action="{{ route('reservations.store') }}">
                    @csrf
                    <input type="hidden" name="slot_id" value="{{ $slot->id }}">

                    <div>
                        <x-input-label for="candidate_name" :value="__('Nombre del solicitante')" />
                        <x-text-input id="candidate_name" name="candidate_name" type="text" class="mt-1 w-full"
                                      :value="old('candidate_name', Auth::user()->name)" required maxlength="100" />
                        <x-input-error :messages="$errors->get('candidate_name')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex gap-3">
                        <x-primary-button>{{ __('Reservar horario') }}</x-primary-button>
                        <a href="{{ route('resources.availability') }}" class="rounded-md px-4 py-2 text-sm text-gray-700 hover:bg-slate-50">{{ __('Cancelar') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
