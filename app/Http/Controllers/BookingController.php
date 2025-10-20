<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Availability; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Mail; 
use App\Mail\BookingConfirmed; 
use Illuminate\Support\Facades\Log; // <-- 1. IMPORTACIÓN AÑADIDA

class BookingController extends Controller
{
    /**
     * Almacena una nueva reserva en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos del formulario
        $validatedData = $request->validate([
            'service_id' => 'required|exists:services,id',
            'start_time' => 'required|date',
        ]);

        $service = Service::findOrFail($validatedData['service_id']);
        $duration = $service->duration;

        // 2. Calcular las horas de inicio y fin
        $startTime = Carbon::parse($validatedData['start_time']);
        $endTime = $startTime->copy()->addMinutes($duration);
        $startTimeSql = $startTime->format('Y-m-d H:i:s');
        $endTimeSql = $endTime->format('Y-m-d H:i:s');


        // --- 3. VALIDACIÓN DE LÍMITES Y COLISIÓN --- 🛡️

        // 3a. Revisa si la cita está DENTRO de un horario disponible
        
        // 2. MEJORA DE LEGIBILIDAD: Usamos dayOfWeekIso (1=Lunes, 7=Domingo)
        $dayOfWeek = $startTime->dayOfWeekIso; 
        
        // 3. CORRECCIÓN DE LÓGICA: Se añade el filtro por service_id
        // Para asegurar que ESE servicio está disponible en ESE horario.
        $availability = Availability::where('service_id', $service->id) 
            ->where('day_of_week', $dayOfWeek)
            ->where('start_time', '<=', $startTime->format('H:i:s'))
            ->where('end_time', '>=', $endTime->format('H:i:s'))
            ->exists(); 

        if (!$availability) {
            return redirect()->route('dashboard')
                ->with('error', '¡Error! El servicio no está disponible en el día u horario seleccionado.');
        }

        // 3b. Revisa si la cita CHOCA con otra reserva existente (Correcto)
        $existingBooking = Booking::where('start_time', '<', $endTimeSql)
            ->where('end_time', '>', $startTimeSql)
            ->exists();
            
        if ($existingBooking) {
            return redirect()->route('dashboard')
                ->with('error', '¡Error! Ese horario ya está reservado. Por favor, elige otro.');
        }

        // --- FIN DE LA VALIDACIÓN ---

        // 4. Crear la reserva (Correcto)
        $newBooking = Booking::create([
            'user_id' => Auth::id(), 
            'service_id' => $validatedData['service_id'],
            'start_time' => $startTimeSql,
            'end_time'   => $endTimeSql,
            'status' => 'confirmed'
        ]);


        // --- 5. SOLUCIÓN AL ERROR 500: MANEJO DE EXCEPCIÓN DE CORREO ---
        try {
            // Intentamos enviar el correo de confirmación
            $newBooking->load('user', 'service');
            Mail::to(Auth::user()->email)->send(new BookingConfirmed($newBooking));
        
        } catch (\Exception $e) {
            // Si el envío falla (ej. límite de Mailtrap), registramos el error
            // pero NO detenemos la aplicación.
            Log::error('Error al enviar email de confirmación: ' . $e->getMessage());
        }
        // --- FIN DE LA SOLUCIÓN ---


        // 6. Redirigir (Ahora siempre se ejecutará)
        return redirect()->route('dashboard')->with('success', '¡Tu cita ha sido reservada con éxito!');
    }


    /**
     * Muestra la lista de citas del usuario.
     */
    public function index()
    {
        $myBookings = Booking::where('user_id', Auth::id())
                                    ->where('start_time', '>=', now())
                                    ->with('service') 
                                    ->orderBy('start_time', 'asc')
                                    ->get();

        return view('bookings.index', [
            'bookings' => $myBookings
        ]);
    }

    /**
     * Cancela (borra) una reserva.
     */
    public function destroy(Booking $booking)
    {
        if (Auth::id() !== $booking->user_id) {
            return redirect()->route('bookings.index')->with('error', 'Acción no autorizada.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')
                         ->with('success', 'Tu cita ha sido cancelada con éxito.');
    }
}