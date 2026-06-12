<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MedicoDashboardController extends Controller
{
    public function index()
    {
        $medico = auth()->user()->medico;
        $citas = $medico ? $medico->citas()->with('paciente')->orderBy('fecha')->orderBy('hora')->get() : collect();

        return view('medico.dashboard', compact('citas'));
    }
}
