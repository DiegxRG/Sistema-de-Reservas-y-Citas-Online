<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;

use Illuminate\Support\Facades\Route;
use App\Models\Service;


// --- Importa los controladores de Admin ---
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\AvailabilityController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Obtenemos solo los servicios que el admin creó
    $services = Service::all();

    // Se los pasamos a la vista 'dashboard'
    return view('dashboard', compact('services'));

})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// Ruta para guardar la reserva
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    // --- ¡AÑADE ESTAS DOS LÍNEAS! ---
    Route::get('/mis-citas', [BookingController::class, 'index'])
         ->name('bookings.index');

    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])
         ->name('bookings.destroy');
    // --- FIN DE LÍNEAS NUEVAS ---
});


// --- Grupo de Rutas del Administrador ---
// Todo lo que esté aquí dentro estará protegido por dos "guardias":
// 1. 'auth': El usuario debe haber iniciado sesión.
// 2. 'admin': El usuario debe tener role='admin' (esto lo configuraremos en el Middleware).
//
// prefix('admin'): Todas las URLs empezarán con /admin (ej. /admin/services)
// name('admin.'): Todos los nombres de ruta empezarán con admin. (ej. admin.services.index)
//
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Ruta: /admin/dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // Tendremos que crear esta vista
    })->name('dashboard');
    
    // Rutas para gestionar servicios (CRUD)
    // Esto crea automáticamente las rutas:
    // GET /admin/services (index)
    // GET /admin/services/create (create)
    // POST /admin/services (store)
    // GET /admin/services/{service} (show)
    // GET /admin/services/{service}/edit (edit)
    // PUT/PATCH /admin/services/{service} (update)
    // DELETE /admin/services/{service} (destroy)
    Route::resource('services', ServiceController::class);
    
    // Rutas para gestionar horarios (CRUD)
    Route::resource('availabilities', AvailabilityController::class);

    // --- RUTAS PARA GESTIONAR CITAS (NUEVO) ---
    
    // 1. Ruta para MOSTRAR la página "Mis Citas"
    Route::get('/mis-citas', [BookingController::class, 'index'])
         ->name('bookings.index');
         
    // 2. Ruta para CANCELAR (Borrar) una cita
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])
         ->name('bookings.destroy');
});
// ------------------------------------------


require __DIR__.'/auth.php';