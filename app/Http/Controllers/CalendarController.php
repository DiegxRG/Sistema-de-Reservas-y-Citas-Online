<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Availability;
use App\Models\Booking;

class CalendarController extends Controller
{
    public function getEvents(Request $request)
    {
        $events = [];

        // --- HORARIOS DISPONIBLES ---
        $availabilities = Availability::all();
        foreach ($availabilities as $availability) {
            $day = $availability->day_of_week;
            if ($day == 7) { $day = 0; } 

            $events[] = [
                'daysOfWeek' => [ $day ],
                'startTime' => $availability->start_time,
                'endTime' => $availability->end_time,
                'display' => 'background',
                // MEJORA: Un verde más brillante (Tailwind 'emerald-300')
                'color' => '#6ee7b7' 
            ];
        }

        // --- RESERVAS OCUPADAS ---
        $bookings = Booking::with('service')->get();
        foreach ($bookings as $booking) {
            $events[] = [
                // MEJORA: Mostramos solo el nombre del servicio
                'title' => $booking->service->name,
                'start' => $booking->start_time,
                'end' => $booking->end_time,
                
                // MEJORA: Un color rojo/ocupado (Tailwind 'red-400')
                'color' => '#f87171',
                'textColor' => '#ffffff'
            ];
        }

        return response()->json($events);
    }
}