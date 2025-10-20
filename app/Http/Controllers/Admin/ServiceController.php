<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // 2. PIDE TODOS LOS SERVICIOS A LA BASE DE DATOS
        $services = Service::all(); 

        // 3. MANDA ESOS SERVICIOS A LA VISTA
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Solo tiene que mostrar la vista del formulario
        return view('admin.services.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // 1. Validar los datos que vienen del formulario
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
        ]);

        // 2. Crear el nuevo servicio en la base de datos
        // (Esto funciona gracias al '$fillable' que pusimos en el Modelo)
        Service::create($validatedData);

        // 3. Redirigir al usuario de vuelta a la lista de servicios
        return redirect()->route('admin.services.index');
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
    public function edit(Service $service)
{
    // Esto se llama "Route Model Binding".
    // Laravel es tan inteligente que, como la ruta es 'services/{service}',
    // él solo busca el servicio en la BD por su ID y nos lo da en la variable $service.

    // Simplemente le pasamos ese servicio a la vista:
    return view('admin.services.edit', compact('service'));
}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Service $service)
{
    // 1. Validar los datos (mismas reglas que 'store')
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'price' => 'nullable|numeric|min:0',
    ]);

    // 2. Actualizar el servicio que Laravel ya encontró por nosotros
    $service->update($validatedData);

    // 3. Redirigir de vuelta a la lista
    return redirect()->route('admin.services.index');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /**
 * Remove the specified resource from storage.
 */
public function destroy(Service $service)
{
    // 1. Laravel (gracias al Route Model Binding) ya encontró el
    //    servicio por nosotros y nos lo pasa en la variable $service.
    //    Simplemente, le decimos que lo borre de la base de datos.
    $service->delete();

    // 2. Redirigimos al usuario de vuelta a la lista de servicios.
    return redirect()->route('admin.services.index');
}
}