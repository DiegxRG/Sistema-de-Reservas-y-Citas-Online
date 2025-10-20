<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    use HasFactory;

    /**
     * Define an accessor to get the day name.
     */
    public function getDayNameAttribute()
    {
        $days = [
            1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves',
            5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'
        ];
        return $days[$this->day_of_week] ?? 'Día no válido';
    }

    // --- ¡THIS IS THE MISSING FUNCTION! ---
    /**
     * Defines the relationship: An Availability BELONGS TO a Service.
     */
    public function service()
    {
        // Assumes 'availabilities' table has a 'service_id' column
        return $this->belongsTo(Service::class);
    }
    // --- END OF MISSING FUNCTION ---


    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'day_of_week',
        'start_time',
        'end_time',
        'service_id', // Make sure service_id is here
    ];
}