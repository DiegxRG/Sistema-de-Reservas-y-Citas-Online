<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Reservas Online</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Scripts de Tailwind y Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .bg-hero {
            background-image: linear-gradient(to right, rgba(26, 32, 44, 0.8), rgba(26, 32, 44, 0.6)), url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
        .carousel-item {
            transition: transform 0.5s ease-in-out, opacity 0.5s ease-in-out;
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-700">

    <!-- Header / Navegación -->
    <header class="absolute top-0 left-0 right-0 z-10 p-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-white font-bold text-xl">ReservaPro</span>
            </div>

            <!-- Enlaces de Login/Registro -->
            @if (Route::has('login'))
            <div class="space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-white hover:underline">Ingresar</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hidden sm:inline-block px-4 py-2 text-sm font-medium text-white bg-indigo-500 rounded-md hover:bg-indigo-600 transition">Registrarse</a>
                    @endif
                @endauth
            </div>
            @endif
        </div>
    </header>

    <!-- Sección Principal (Hero) -->
    <main>
        <section class="relative min-h-screen flex items-center justify-center bg-hero">
            <div class="text-center text-white px-4">
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight">Agenda tu Cita, Simplifica tu Vida</h1>
                <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-300">Bienvenido a nuestro sistema de reservas online. Gestiona tus servicios y horarios de forma fácil y eficiente. Regístrate para empezar.</p>
                <div class="mt-8 flex justify-center gap-4">
                    <a href="{{ route('register') }}" class="px-8 py-3 text-lg font-semibold text-white bg-indigo-600 rounded-lg shadow-lg hover:bg-indigo-700 transform hover:scale-105 transition">Crear Cuenta</a>
                    <a href="{{ route('login') }}" class="px-8 py-3 text-lg font-semibold text-indigo-600 bg-white rounded-lg shadow-lg hover:bg-slate-100 transform hover:scale-105 transition">Ya tengo cuenta</a>
                </div>
            </div>
        </section>

        <!-- Sección de Carrusel de Servicios -->
        @if(isset($services) && $services->count() > 0)
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-3xl font-extrabold text-slate-900">Nuestros Servicios Destacados</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-500">Descubre los servicios que puedes agendar con nosotros.</p>
                </div>

                <div x-data="{
                    activeSlide: 0,
                    services: {{ $services->count() }},
                    next() { this.activeSlide = (this.activeSlide + 1) % this.services },
                    prev() { this.activeSlide = (this.activeSlide - 1 + this.services) % this.services },
                    autoplay() { setInterval(() => { this.next() }, 4000) }
                }" x-init="autoplay()" class="relative mt-12">
                    
                    <!-- Contenedor de slides -->
                    <div class="relative w-full h-80 overflow-hidden rounded-lg">
                        @foreach($services as $index => $service)
                        <div x-show="activeSlide === {{ $index }}" 
                             class="absolute inset-0 w-full h-full carousel-item flex items-center justify-center bg-slate-100 p-8"
                             x-transition:enter="transform transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 translate-x-1/2"
                             x-transition:enter-end="opacity-100 translate-x-0"
                             x-transition:leave="transform transition ease-in duration-500"
                             x-transition:leave-start="opacity-100 translate-x-0"
                             x-transition:leave-end="opacity-0 -translate-x-1/2">
                            <div class="text-center">
                                <h3 class="text-2xl font-bold text-indigo-700">{{ $service->name }}</h3>
                                <p class="mt-2 text-slate-600">{{ $service->description ?? 'Servicio profesional para tu bienestar.' }}</p>
                                <p class="mt-4 font-semibold text-slate-800">Duración: {{ $service->duration }} min | Precio: S/.{{ number_format($service->price, 2) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Botones de Navegación -->
                    <button @click="prev()" class="absolute top-1/2 left-4 -translate-y-1/2 bg-white/50 p-2 rounded-full text-slate-700 hover:bg-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button @click="next()" class="absolute top-1/2 right-4 -translate-y-1/2 bg-white/50 p-2 rounded-full text-slate-700 hover:bg-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>

                </div>
            </div>
        </section>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-slate-800 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-slate-400">
            <p>&copy; {{ date('Y') }} ReservaPro. Todos los derechos reservados.</p>
        </div>
    </footer>

</body>
</html>
