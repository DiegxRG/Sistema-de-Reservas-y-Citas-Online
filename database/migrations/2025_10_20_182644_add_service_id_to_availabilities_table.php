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
    Schema::table('availabilities', function (Blueprint $table) {
        // Añadimos la columna 'service_id' después de 'id'
        // 'nullable()' por si quieres un horario general (aunque no lo usaremos)
        // 'constrained()' crea la llave foránea a la tabla 'services'
        $table->foreignId('service_id')->after('id')->nullable()->constrained()->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
{
    Schema::table('availabilities', function (Blueprint $table) {
        // Esto borra la llave foránea y la columna
        $table->dropForeign(['service_id']);
        $table->dropColumn('service_id');
    });
}
};
