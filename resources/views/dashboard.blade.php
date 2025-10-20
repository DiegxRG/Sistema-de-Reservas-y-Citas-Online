<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reservar Cita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-6 p-6 bg-indigo-50 border border-indigo-200 rounded-lg">
                        <h3 class="text-xl font-semibold text-indigo-800">¡Hola, {{ Auth::user()->name }}!</h3>
                        <p class="mt-2 text-gray-700">Bienvenido a nuestro sistema de reservas. Sigue estos pasos para agendar tu cita:</p>
                        <ul class="list-disc list-inside mt-2 text-sm text-gray-600 space-y-1">
                            <li>Los bloques en <span class="font-bold" style="color: #34d399;">verde claro</span> son nuestros horarios disponibles.</li>
                            <li>Los bloques en <span class="font-bold" style="color: #f87171;">rojo</span> ya están ocupados.</li>
                            <li>Haz clic en un horario verde para seleccionar tu hora de inicio.</li>
                            <li>El sistema calculará la hora de fin automáticamente según el servicio que elijas.</li>
                        </ul>
                    </div>
                    <div id="calendar"></div>

                    
                    <div x-data="{ open: false, startTime: '', endTime: '', selectedServiceId: '' }" 
                         x-show="open" 
                         @open-modal.window="
                             open = true; 
                             startTime = $event.detail.start; 
                             endTime = $event.detail.end;
                         "
                         style="display: none;"
                         class="fixed z-10 inset-0 overflow-y-auto"
                         aria-labelledby="modal-title" role="dialog" aria-modal="true">
                        
                         <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                            <div @click.away="open = false" 
                                 class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                <form method="POST" action="{{ route('bookings.store') }}">
                                    @csrf
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Confirmar tu Reserva</h3>
                                        <div class="mt-4">
                                            <p class="text-sm text-gray-600 mb-4">Estás a punto de reservar una cita para:</p>
                                            <input type="hidden" name="start_time" :value="startTime">
                                            <input type="hidden" name="end_time" :value="endTime">
                                            <p><strong>Día:</strong> <span x-text="new Date(startTime).toLocaleDateString('es-ES', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })"></span></p>
                                            <p><strong>Hora:</strong> <span x-text="new Date(startTime).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })"></span>
                                                 a <span x-text="new Date(endTime).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })"></span></p>
                                            <div class="mt-4">
                                                <label for="service_id" class="block font-medium text-sm text-gray-700">Selecciona el Servicio</label>
                                                <select name="service_id" id="service_id" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                                    <option value="">-- Elige un servicio --</option>
                                                    @foreach($services as $service)
                                                        <option value="{{ $service->id }}">{{ $service->name }} ({{ $service->duration }} min)</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">
                                            Confirmar Reserva
                                        </button>
                                        <button @click="open = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                            Cancelar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new window.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            locale: 'es',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: '/api/calendar-events',
            selectable: true,
            select: function(info) {
                calendar.unselect();
                window.dispatchEvent(new CustomEvent('open-modal', { 
                    detail: { 
                        start: info.startStr, 
                        end: info.endStr 
                    } 
                }));
            }
        });
        calendar.render();
    });
    </script>
    @endpush
</x-app-layout>