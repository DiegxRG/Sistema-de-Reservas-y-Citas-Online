<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Panel de Administración') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
                
                {{-- Contenido Principal --}}
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">
                        ¡Bienvenido, Administrador!
                    </h1>
                    <p class="text-gray-600">
                        Este es el centro de control de tu sistema. Desde aquí puedes gestionar los servicios y tus horarios de atención.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    {{-- Tarjeta 1: Gestión de Servicios (Esta sí funciona) --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 shadow-md hover:shadow-lg transition duration-200">
                        <h2 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1v-3.25m-7.25 0h14.5a.75.75 0 00.75-.75V8.5a.75.75 0 00-.75-.75h-14.5a.75.75 0 00-.75.75v7.5c0 .414.336.75.75.75z"></path></svg>
                            Servicios
                        </h2>
                        <p class="text-sm text-gray-500 mb-4">
                            Crea, edita y elimina los servicios que tus clientes pueden reservar (nombre, duración, precio).
                        </p>
                        <a href="{{ route('admin.services.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium flex items-center">
                            Gestionar Servicios
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    
                    {{-- Tarjeta 2: Gestión de Horarios (¡La acabamos de hacer!) --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 shadow-md hover:shadow-lg transition duration-200">
                        <h2 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                           <svg class="w-6 h-6 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-4 4h.01M12 7v3.25m-4.5 0h9"></path></svg>
                            Horarios
                        </h2>
                        <p class="text-sm text-gray-500 mb-4">
                            Define tus horas de trabajo para cada día de la semana para que los clientes puedan reservar.
                        </p>
                        <!-- CAMBIO AQUÍ: Apuntamos a la ruta de horarios que SÍ existe -->
                        <a href="{{ route('admin.availabilities.index') }}" class="text-green-600 hover:text-green-800 font-medium flex items-center">
                            Gestionar Horarios
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>

                    {{-- Tarjeta 3: Gestión de Clientes (Aún no existe) --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 shadow-md hover:shadow-lg transition duration-200 opacity-50">
                        <h2 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Clientes
                        </h2>
                        <p class="text-sm text-gray-500 mb-4">
                            Controla los datos de los clientes y revisa su historial de reservas. (Próximamente).
                        </p>
                        <!-- CAMBIO AQUÍ: Usamos href="#" para desactivar el enlace -->
                        <a href="#" class="text-blue-600 font-medium flex items-center cursor-not-allowed">
                            Ver Listado
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>