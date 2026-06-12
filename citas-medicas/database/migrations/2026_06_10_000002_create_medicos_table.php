<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicos', function (Blueprint $table) {
            $table->id('id_medico');
            $table->string('nombres', 120);
            $table->string('apellidos', 120);
            $table->string('especialidad', 120);
            $table->string('telefono', 50)->nullable();
            $table->string('correo', 150)->unique();
            $table->text('direccion')->nullable();
            $table->date('fecha_registro')->nullable();
            $table->string('estado', 50)->default('Activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};
