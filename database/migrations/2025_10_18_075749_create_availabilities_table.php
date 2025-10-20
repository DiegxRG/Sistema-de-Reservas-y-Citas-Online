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
    Schema::create('availabilities', function (Blueprint $table) {
        $table->id();
        $table->unsignedTinyInteger('day_of_week'); // 1=Lunes, 2=Martes, etc.
        $table->time('start_time'); // ej. "09:00:00"
        $table->time('end_time');   // ej. "17:00:00"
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
        Schema::dropIfExists('availabilities');
    }
};
