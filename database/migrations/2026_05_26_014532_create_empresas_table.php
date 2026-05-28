<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id('id_empresa');
            $table->string('rif',20)->unique();
            $table->string('razon_social',200);
            $table->string('password_hash',255);
            $table->string('email',150);
            $table->string('direccion_fiscal');
            $table->string('telefono');
            $table->timestamps();
            $table->timestamp('ultimo_login');
            $table->foreignId('tipo_empresas_id') // Convención: nombre_tabla_id
            ->constrained('tipo_empresas');
            $table->integer('estatus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
