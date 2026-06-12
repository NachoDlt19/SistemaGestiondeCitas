<?php

namespace App\Http\Controllers;

use App\Http\Requests\HistorialRequest;
use App\Models\Historial;
use App\Models\Paciente;

class HistorialController extends Controller
{
    public function index()
    {
        $search = request('search');
        $historiales = Historial::with('paciente')
            ->when($search, fn($query) => $query->whereHas('paciente', fn($sub) => $sub->where('nombres', 'like', "%{$search}%")->orWhere('apellidos', 'like', "%{$search}%")))
            ->latest('fecha')
            ->paginate(10)
            ->withQueryString();

        return view('historiales.index', compact('historiales', 'search'));
    }

    public function create()
    {
        $pacientes = Paciente::orderBy('nombres')->get();
        return view('historiales.create', compact('pacientes'));
    }

    public function store(HistorialRequest $request)
    {
        Historial::create($request->validated());
        return redirect()->route('historiales.index')->with('success', 'Historial clínico creado correctamente.');
    }

    public function show(Historial $historial)
    {
        $historial->load(['paciente', 'recetas']);
        return view('historiales.show', compact('historial'));
    }

    public function edit(Historial $historial)
    {
        $pacientes = Paciente::orderBy('nombres')->get();
        return view('historiales.edit', compact('historial', 'pacientes'));
    }

    public function update(HistorialRequest $request, Historial $historial)
    {
        $historial->update($request->validated());
        return redirect()->route('historiales.index')->with('success', 'Historial clínico actualizado correctamente.');
    }

    public function destroy(Historial $historial)
    {
        $historial->delete();
        return redirect()->route('historiales.index')->with('success', 'Historial clínico eliminado correctamente.');
    }
}
