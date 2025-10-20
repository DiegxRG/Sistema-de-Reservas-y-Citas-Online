<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
    public function up(): void
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        
        // Esta es la "llave foránea" que conecta con el usuario
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // Esta es la "llave foránea" que conecta con el servicio
        $table->foreignId('service_id')->constrained()->onDelete('cascade');

        $table->dateTime('start_time'); // La fecha y hora exactas de la cita
        $table->dateTime('end_time');   // Fecha y hora de fin
        $table->string('status')->default('pending'); // 'pending', 'confirmed', 'cancelled'
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
