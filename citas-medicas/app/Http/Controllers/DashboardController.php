<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Medico;
use App\Models\Paciente;

class DashboardController extends Controller
{
    public function index()
    {
        $totales = [
            'medicos' => Medico::count(),
            'pacientes' => Paciente::count(),
            'citas' => Cita::count(),
            'pendientes' => Cita::where('estado', 'Pendiente')->count(),
            'atendidas' => Cita::where('estado', 'Atendida')->count(),
        ];

        $ultimasCitas = Cita::with(['paciente', 'medico'])->latest('fecha')->limit(5)->get();

        return view('dashboard', compact('totales', 'ultimasCitas'));
    }
}
