<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    
    /**
     * Define la relación de que un Servicio puede tener muchas Reservas (1:N).
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function availabilities()
{
    return $this->hasMany(Availability::class);
}

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'duration',
        'price',
    ];
}