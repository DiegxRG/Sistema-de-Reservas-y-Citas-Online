<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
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
});
// ------------------------------------------


require __DIR__.'/auth.php';