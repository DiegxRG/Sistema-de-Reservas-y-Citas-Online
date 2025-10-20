<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Asegúrate de que esta línea esté presente
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Verificar si hay un usuario autenticado
        if (!Auth::check()) {
            return redirect('login'); // Redirige al login si no está logueado
        }
        
        // 2. Verificar si el usuario autenticado es un administrador
        // Asumimos que tienes un campo 'admin' (o similar) en la tabla 'users'.
        if (Auth::user()->admin === 0) { 
            // Si el campo 'admin' es 0, significa que NO es admin.
            return redirect('/')->with('error', 'No tienes permisos para acceder a esta área.');
        }

        // Si es admin (Auth::user()->admin es 1), permite el acceso
        return $next($request);
    }
}