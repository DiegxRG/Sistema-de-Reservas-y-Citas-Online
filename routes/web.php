<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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


// --- AÑADE ESTE BLOQUE AQUÍ ---
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Ruta principal del Panel
    Route::get('/admin', function () {
        return view('admin.index'); // Carga la vista de inicio del panel
    })->name('admin.index');

    // Rutas para Servicios
    Route::get('/admin/servicios', App\Http\Controllers\Admin\ServiceController::class)
        ->name('admin.services.index');

    // Rutas para Reservas (Bookings)
    Route::get('/admin/reservas', App\Http\Controllers\Admin\BookingController::class)
        ->name('admin.bookings.index');
    
});
// ------------------------------


require __DIR__.'/auth.php';