<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Models\Service; // <-- Import Service model
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Load availabilities WITH their associated service, ordered
        $availabilities = Availability::with('service')
                                      ->orderBy('service_id') // Group by service
                                      ->orderBy('day_of_week') // Then by day
                                      ->get();
        
        return view('admin.availabilities.index', compact('availabilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get all services to show in the dropdown
        $services = Service::orderBy('name')->get();
        
        // Pass services to the view
        return view('admin.availabilities.create', compact('services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate all fields, including the new service_id
        $validatedData = $request->validate([
            'service_id' => 'required|exists:services,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'service_id.required' => 'Debes seleccionar un servicio.',
            'day_of_week.required' => 'El día de la semana es obligatorio.',
            'start_time.required' => 'La hora de inicio es obligatoria.',
            'end_time.required' => 'La hora de fin es obligatoria.',
            'end_time.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);

        Availability::create($validatedData);

        return redirect()->route('admin.availabilities.index')->with('success', 'Horario añadido con éxito.');
    }

    /**
     * Show the form for editing the specified resource.
     * (We should update this too for consistency)
     */
    public function edit(Availability $availability)
    {
        // Get all services for the dropdown
        $services = Service::orderBy('name')->get();
        // Load the service associated with this availability for the form
        $availability->load('service'); 
        
        return view('admin.availabilities.edit', compact('availability', 'services'));
    }

    /**
     * Update the specified resource in storage.
     * (We should update this too for consistency)
     */
    public function update(Request $request, Availability $availability)
    {
         // Validate all fields, including the new service_id
        $validatedData = $request->validate([
            'service_id' => 'required|exists:services,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'service_id.required' => 'Debes seleccionar un servicio.',
            // ... other messages
        ]);

        $availability->update($validatedData);

        return redirect()->route('admin.availabilities.index')->with('success', 'Horario actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Availability $availability)
    {
        $availability->delete();
        return redirect()->route('admin.availabilities.index')->with('success', 'Horario eliminado con éxito.');
    }
}