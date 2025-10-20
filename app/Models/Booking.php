<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// Importamos los modelos relacionados. Aunque estén en el mismo namespace, 
// es una buena práctica de claridad.
use App\Models\User;
use App\Models\Service;

class Booking extends Model
{
    use HasFactory;
    
    // --- Relaciones de Eloquent ---
    
    /**
     * Define la relación de que la reserva pertenece a un Usuario (N:1).
     */
    public function user()
    {
        // Esto asume que la tabla 'bookings' tiene una columna 'user_id'.
        return $this->belongsTo(User::class);
    }

    /**
     * Define la relación de que la reserva pertenece a un Servicio (N:1).
     */
    public function service()
    {
        // Esto asume que la tabla 'bookings' tiene una columna 'service_id'.
        return $this->belongsTo(Service::class);
    }
    
    // Opcional: Si usas asignación masiva, añade esto.
    // protected $fillable = ['user_id', 'service_id', 'fecha', 'hora'];
}