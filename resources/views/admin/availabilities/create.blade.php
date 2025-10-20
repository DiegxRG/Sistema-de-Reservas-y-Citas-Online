<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Añadir Nuevo Horario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                            <strong>¡Ups! Hubo algunos problemas:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.availabilities.store') }}">
                        @csrf 

                        <div>
                            <label for="service_id" class="block font-medium text-sm text-gray-700">Servicio Asociado</label>
                            <select name="service_id" id="service_id" required
                                    class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Selecciona un servicio --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mt-4">
                            <label for="day_of_week" class="block font-medium text-sm text-gray-700">Día de la Semana</label>
                            <select name="day_of_week" id="day_of_week" required
                                    class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Selecciona un día</option>
                                <option value="1" {{ old('day_of_week') == 1 ? 'selected' : '' }}>Lunes</option>
                                <option value="2" {{ old('day_of_week') == 2 ? 'selected' : '' }}>Martes</option>
                                <option value="3" {{ old('day_of_week') == 3 ? 'selected' : '' }}>Miércoles</option>
                                <option value="4" {{ old('day_of_week') == 4 ? 'selected' : '' }}>Jueves</option>
                                <option value="5" {{ old('day_of_week') == 5 ? 'selected' : '' }}>Viernes</option>
                                <option value="6" {{ old('day_of_week') == 6 ? 'selected' : '' }}>Sábado</option>
                                <option value="7" {{ old('day_of_week') == 7 ? 'selected' : '' }}>Domingo</option>
                            </select>
                        </div>

                        <div class="mt-4">
                            <label for="start_time" class="block font-medium text-sm text-gray-700">Hora de Inicio</label>
                            <input type="time" name="start_time" id="start_time" required value="{{ old('start_time') }}"
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="mt-4">
                            <label for="end_time" class="block font-medium text-sm text-gray-700">Hora de Fin</label>
                            <input type="time" name="end_time" id="end_time" required value="{{ old('end_time') }}"
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" 
                                    class="px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Guardar Horario
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>