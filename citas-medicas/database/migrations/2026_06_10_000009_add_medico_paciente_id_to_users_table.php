<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('medico_id')->nullable()->after('role');
            $table->unsignedBigInteger('paciente_id')->nullable()->after('medico_id');

            $table->foreign('medico_id')->references('id_medico')->on('medicos')->onDelete('set null');
            $table->foreign('paciente_id')->references('id_paciente')->on('pacientes')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['medico_id']);
            $table->dropForeign(['paciente_id']);
            $table->dropColumn(['medico_id', 'paciente_id']);
        });
    }
};
