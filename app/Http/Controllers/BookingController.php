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

        // 2. Calcular las horas de inicio y fin (como objetos Carbon)
        $startTime = Carbon::parse($validatedData['start_time']);
        $endTime = $startTime->copy()->addMinutes($duration);
        
        // Formatear para la base de datos
        $startTimeSql = $startTime->format('Y-m-d H:i:s');
        $endTimeSql = $endTime->format('Y-m-d H:i:s');


        // --- 3. VALIDACIÓN DE LÍMITES Y COLISIÓN --- 🛡️

        // 3a. Revisa si la cita está DENTRO de un horario disponible
        // 1=Lunes, 7=Domingo (ajuste necesario para la lógica de Availability)
        $dayOfWeek = $startTime->dayOfWeek == 0 ? 7 : $startTime->dayOfWeek; 
        
        $availability = Availability::where('day_of_week', $dayOfWeek)
            ->where('start_time', '<=', $startTime->format('H:i:s'))
            ->where('end_time', '>=', $endTime->format('H:i:s'))
            ->exists(); 

        if (!$availability) {
            // Si no existe, significa que la cita está fuera del horario laboral
            return redirect()->route('dashboard')
                ->with('error', '¡Error! La cita está fuera del horario disponible.');
        }

        // 3b. Revisa si la cita CHOCA con otra reserva existente
        $existingBooking = Booking::where('start_time', '<', $endTimeSql)
            ->where('end_time', '>', $startTimeSql)
            ->exists();
            
        if ($existingBooking) {
            // ¡Error! Ya hay una cita en ese bloque
            return redirect()->route('dashboard')
                ->with('error', '¡Error! Ese horario ya está reservado. Por favor, elige otro.');
        }

        // --- FIN DE LA VALIDACIÓN ---


        // 4. Crear la reserva (Si pasó las validaciones)
        // CAMBIO: Guardamos la nueva reserva en una variable $newBooking
        $newBooking = Booking::create([
            'user_id' => Auth::id(), 
            'service_id' => $validatedData['service_id'],
            'start_time' => $startTimeSql,
            'end_time' 	 => $endTimeSql,
            'status' => 'confirmed'
        ]);

        // --- ¡ACCIÓN NUEVA! ---
        // 5. Enviar el correo de confirmación
        // Usamos 'with' para cargar los datos del servicio y usuario que el email necesita
        $newBooking->load('user', 'service');
        Mail::to(Auth::user()->email)->send(new BookingConfirmed($newBooking));
        // --- FIN DE LA ACCIÓN ---

        // 6. Redirigir
        return redirect()->route('dashboard')->with('success', '¡Tu cita ha sido reservada con éxito!');
    }

    public function index()
    {
        // 1. Buscamos las reservas solo del usuario que está logueado
        // 2. 'where('start_time', '>=', now())' -> Muestra solo citas futuras
        // 3. 'orderBy('start_time', 'asc')' -> Ordena de la más próxima a la más lejana
        $myBookings = Booking::where('user_id', Auth::id())
                                 ->where('start_time', '>=', now())
                                 ->with('service') // Carga también la info del servicio
                                 ->orderBy('start_time', 'asc')
                                 ->get();

        // 4. Mandamos esos datos a la vista que vamos a crear
        return view('bookings.index', [
            'bookings' => $myBookings
        ]);
    }

    /**
     * Cancela (borra) una reserva.
     */
    public function destroy(Booking $booking)
    {
        // --- ¡PASO DE SEGURIDAD! ---
        // Verificamos que la reserva que se intenta borrar
        // le pertenezca al usuario que está logueado.
        if (Auth::id() !== $booking->user_id) {
            // Si no es su cita, lo sacamos.
            return redirect()->route('bookings.index')->with('error', 'Acción no autorizada.');
        }

        // Si todo está bien, borramos la reserva
        $booking->delete();

        // Redirigimos de vuelta a "Mis Citas" con un mensaje
        return redirect()->route('bookings.index')
                         ->with('success', 'Tu cita ha sido cancelada con éxito.');
    }

} // <-- LLAVE DE CIERRE DE CLASE CORREGIDA
