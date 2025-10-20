<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis Próximas Citas') }}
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

                    <h3 class="text-lg font-medium mb-4">Tus Reservas</h3>
                    
                    <div class="space-y-4">
                        @forelse ($bookings as $booking)
                            <div class="p-4 border rounded-lg flex justify-between items-center">
                                <div>
                                    <h4 class="font-bold text-lg text-indigo-600">{{ $booking->service->name }}</h4>
                                    <p class="text-gray-700">
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('l, d \d\e F \d\e Y') }}
                                    </p>
                                    <p class="text-gray-600 text-sm">
                                        De {{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }} 
                                        a {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}
                                    </p>
                                </div>
                                
                                <div>
                                    <form method="POST" action="{{ route('bookings.destroy', $booking) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-4 py-2 bg-red-600 text-white text-xs font-semibold rounded-lg hover:bg-red-700"
                                                onclick="return confirm('¿Estás seguro de que quieres cancelar esta cita?')">
                                            Cancelar Cita
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500">No tienes ninguna cita próxima reservada.</p>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>