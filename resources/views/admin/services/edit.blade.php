<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Servicio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('admin.services.update', $service) }}">
                        @csrf
                        @method('PUT') <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">Nombre</label>
                            <input type="text" name="name" id="name" required 
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300"
                                   value="{{ old('name', $service->name) }}">
                        </div>

                        <div class="mt-4">
                            <label for="description" class="block font-medium text-sm text-gray-700">Descripción</label>
                            <textarea name="description" id="description" rows="3"
                                      class="block mt-1 w-full rounded-md shadow-sm border-gray-300">{{ old('description', $service->description) }}</textarea>
                        </div>

                        <div class="mt-4">
                            <label for="duration" class="block font-medium text-sm text-gray-700">Duración (en minutos)</label>
                            <input type="number" name="duration" id="duration" required min="1"
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300"
                                   value="{{ old('duration', $service->duration) }}">
                        </div>

                        <div class="mt-4">
                            <label for="price" class="block font-medium text-sm text-gray-700">Precio</label>
                            <input type="number" name="price" id="price" step="0.01" min="0"
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300"
                                   value="{{ old('price', $service->price) }}">
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" 
                                    class="px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Actualizar Servicio
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>