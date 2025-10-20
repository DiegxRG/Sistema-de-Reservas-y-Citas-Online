<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
// No necesitas 'Auth' facade si usas el helper auth()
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
        // 1. Revisa si el rol del usuario logueado es 'admin'
        // No necesitas 'Auth::check()' porque el middleware 'auth' 
        // que pusimos en web.php ya hizo esa revisión.
        
        if (auth()->user()->role === 'admin') {
            
            // 2. Si SÍ es 'admin', déjalo pasar.
            return $next($request);
        }

        // 3. Si NO es 'admin', redirígelo al dashboard de cliente.
        return redirect('/dashboard');
    }
}