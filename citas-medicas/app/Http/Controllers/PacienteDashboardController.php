<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PacienteDashboardController extends Controller
{
    public function index()
    {
        $paciente = auth()->user()->paciente;
        $citas = $paciente ? $paciente->citas()->with('medico')->orderBy('fecha')->orderBy('hora')->get() : collect();

        return view('paciente.dashboard', compact('citas'));
    }
}
