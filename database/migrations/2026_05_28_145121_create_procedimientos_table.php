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
        Schema::create('procedimientos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('area_id');
            $table->foreign('area_id')->references('id')->on('areas');
            $table->unsignedBigInteger('coordinacion_id');
            $table->foreign('coordinacion_id')->references('id')->on('coordinaciones');
            $table->string('n_procedimiento', 30);
            $table->string('procedimiento', 255);
            $table->timestamp('fecha_vigencia')->nullable();
            $table->timestamp('fecha_revision')->nullable();
            $table->string('pdf_path',255);
            $table->integer('estatus_procedimiento_id')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procedimientos');
    }
};
