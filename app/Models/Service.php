<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Necesitas importar el modelo Booking para que PHP lo reconozca
use App\Models\Booking;

class Service extends Model
{
    use HasFactory;
    
    /**
     * Define la relación de que un Servicio puede tener muchas Reservas (1:N).
     */
    public function bookings()
    {
        // Esto asume que la tabla 'bookings' tiene una columna 'service_id'.
        return $this->hasMany(Booking::class);
    }
}