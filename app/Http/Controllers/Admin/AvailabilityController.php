<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Availability;

class AvailabilityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
{
    // Pedimos los horarios y los ordenamos por el número del día
    $availabilities = Availability::orderBy('day_of_week')->get();

    // Los mandamos a la vista que vamos a crear
    return view('admin.availabilities.index', compact('availabilities'));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Solo mostramos el formulario
        return view('admin.availabilities.create');
    }

    /**
     * Store a newly created resource in storage.
     * (ESTA ES LA LÓGICA 'STORE')
     */
    public function store(Request $request)
    {
        // 1. Validamos los datos del formulario
        $validatedData = $request->validate([
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            // Mensajes de error en español
            'day_of_week.required' => 'El día de la semana es obligatorio.',
            'start_time.required' => 'La hora de inicio es obligatoria.',
            'end_time.required' => 'La hora de fin es obligatoria.',
            'end_time.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);

        // 2. Creamos el registro en la base de datos
        Availability::create($validatedData);

        // 3. Redirigimos de vuelta a la lista
        return redirect()->route('admin.availabilities.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   /**
     * Show the form for editing the specified resource.
     * (ESTA ES LA LÓGICA 'EDIT')
     */
    public function edit(Availability $availability)
    {
        // Laravel encuentra el horario por su ID automáticamente
        // y lo manda a la vista 'edit' que vamos a crear.
        return view('admin.availabilities.edit', compact('availability'));
    }

    /**
     * Update the specified resource in storage.
     * (ESTA ES LA LÓGICA 'UPDATE')
     */
    public function update(Request $request, Availability $availability)
    {
        // 1. Validamos los datos (mismas reglas que 'store')
        $validatedData = $request->validate([
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'day_of_week.required' => 'El día de la semana es obligatorio.',
            'start_time.required' => 'La hora de inicio es obligatoria.',
            'end_time.required' => 'La hora de fin es obligatoria.',
            'end_time.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);

        // 2. Actualizamos el horario que Laravel ya encontró por nosotros
        $availability->update($validatedData);

        // 3. Redirigimos de vuelta a la lista
        return redirect()->route('admin.availabilities.index');
    }

    /**
     * Remove the specified resource from storage.
     * (ESTA ES LA LÓGICA 'DESTROY')
     */
    public function destroy(Availability $availability)
    {
        // 1. Laravel encuentra el horario y lo borra
        $availability->delete();

        // 2. Redirigimos de vuelta a la lista
        return redirect()->route('admin.availabilities.index');
    }
}