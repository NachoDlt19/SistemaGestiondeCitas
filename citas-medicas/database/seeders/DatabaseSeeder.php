<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Factura;
use App\Models\Historial;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Receta;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin Principal',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $especialidad1 = Especialidad::updateOrCreate([
            'nombre' => 'Cardiología',
        ], [
            'descripcion' => 'Atención de enfermedades del corazón.',
            'estado' => 'Activo',
        ]);

        $especialidad2 = Especialidad::updateOrCreate([
            'nombre' => 'Pediatría',
        ], [
            'descripcion' => 'Atención médica a niños y adolescentes.',
            'estado' => 'Activo',
        ]);

        $medico1 = Medico::updateOrCreate([
            'correo' => 'juan.perez@example.com',
        ], [
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
            'especialidad' => 'Cardiología',
            'telefono' => '71234567',
            'direccion' => 'Av. Principal 123',
            'fecha_registro' => Carbon::today()->subDays(20)->toDateString(),
            'estado' => 'Activo',
        ]);

        $medico2 = Medico::updateOrCreate([
            'correo' => 'maria.gonzalez@example.com',
        ], [
            'nombres' => 'María',
            'apellidos' => 'González',
            'especialidad' => 'Pediatría',
            'telefono' => '71234568',
            'direccion' => 'Calle Secundaria 45',
            'fecha_registro' => Carbon::today()->subDays(15)->toDateString(),
            'estado' => 'Activo',
        ]);

        $paciente1 = Paciente::updateOrCreate([
            'ci' => '12345678',
        ], [
            'nombres' => 'Carlos',
            'apellidos' => 'Ramírez',
            'fecha_nacimiento' => '1985-07-10',
            'sexo' => 'M',
            'telefono' => '71234569',
            'correo' => 'carlos.ramirez@example.com',
            'direccion' => 'Zona Norte 10',
            'fecha_registro' => Carbon::today()->subDays(10)->toDateString(),
            'estado' => 'Activo',
        ]);

        $paciente2 = Paciente::updateOrCreate([
            'ci' => '87654321',
        ], [
            'nombres' => 'Ana',
            'apellidos' => 'Torres',
            'fecha_nacimiento' => '1990-02-14',
            'sexo' => 'F',
            'telefono' => '71234570',
            'correo' => 'ana.torres@example.com',
            'direccion' => 'Barrio Central 22',
            'fecha_registro' => Carbon::today()->subDays(8)->toDateString(),
            'estado' => 'Activo',
        ]);

        User::updateOrCreate([
            'email' => 'medico@example.com',
        ], [
            'name' => 'Dr. Médico',
            'password' => Hash::make('password123'),
            'role' => 'medico',
            'medico_id' => $medico1->id_medico,
        ]);

        User::updateOrCreate([
            'email' => 'paciente@example.com',
        ], [
            'name' => 'Paciente Ejemplo',
            'password' => Hash::make('password123'),
            'role' => 'paciente',
            'paciente_id' => $paciente1->id_paciente,
        ]);

        Cita::updateOrCreate([
            'id_paciente' => $paciente1->id_paciente,
            'id_medico' => $medico1->id_medico,
            'fecha' => Carbon::today()->addDays(2)->toDateString(),
            'hora' => '09:00',
        ], [
            'motivo' => 'Chequeo cardiológico general.',
            'estado' => 'Pendiente',
        ]);

        Cita::updateOrCreate([
            'id_paciente' => $paciente2->id_paciente,
            'id_medico' => $medico2->id_medico,
            'fecha' => Carbon::today()->addDays(1)->toDateString(),
            'hora' => '11:30',
        ], [
            'motivo' => 'Consulta pediátrica de control.',
            'estado' => 'Confirmada',
        ]);

        $historial1 = Historial::updateOrCreate([
            'id_paciente' => $paciente1->id_paciente,
            'fecha' => Carbon::today()->subDays(5)->toDateString(),
        ], [
            'diagnostico' => 'Hipertensión leve',
            'tratamiento' => 'Medicamento antihipertensivo diario',
            'observaciones' => 'Revisar presión cada semana.',
        ]);

        $historial2 = Historial::updateOrCreate([
            'id_paciente' => $paciente2->id_paciente,
            'fecha' => Carbon::today()->subDays(3)->toDateString(),
        ], [
            'diagnostico' => 'Infección respiratoria leve',
            'tratamiento' => 'Antibiótico por 5 días',
            'observaciones' => 'Control de síntomas al finalizar el tratamiento.',
        ]);

        Receta::updateOrCreate([
            'id_historial' => $historial1->id_historial,
            'fecha' => Carbon::today()->subDays(5)->toDateString(),
        ], [
            'medicamentos' => 'Losartán 50mg',
            'indicaciones' => 'Tomar una vez al día después del desayuno.',
        ]);

        Receta::updateOrCreate([
            'id_historial' => $historial2->id_historial,
            'fecha' => Carbon::today()->subDays(3)->toDateString(),
        ], [
            'medicamentos' => 'Amoxicilina 500mg',
            'indicaciones' => 'Tomar cada 8 horas durante 5 días.',
        ]);

        Factura::updateOrCreate([
            'id_paciente' => $paciente1->id_paciente,
            'fecha' => Carbon::today()->subDays(4)->toDateString(),
        ], [
            'monto' => 120.00,
            'descripcion' => 'Consulta cardiológica y exámenes.',
            'estado_pago' => 'Pagado',
        ]);

        Factura::updateOrCreate([
            'id_paciente' => $paciente2->id_paciente,
            'fecha' => Carbon::today()->subDays(2)->toDateString(),
        ], [
            'monto' => 75.50,
            'descripcion' => 'Consulta pediátrica y revisión.',
            'estado_pago' => 'Pendiente',
        ]);
    }
}
