<?php

namespace App\Http\Controllers;

use App\Http\Requests\EspecialidadRequest;
use App\Models\Especialidad;

class EspecialidadController extends Controller
{
    public function index()
    {
        $search = request('search');
        $especialidades = Especialidad::when($search, fn($query) => $query->where('nombre', 'like', "%{$search}%"))->latest('id_especialidad')->paginate(10)->withQueryString();
        return view('especialidades.index', compact('especialidades', 'search'));
    }

    public function create()
    {
        return view('especialidades.create');
    }

    public function store(EspecialidadRequest $request)
    {
        Especialidad::create($request->validated());
        return redirect()->route('especialidades.index')->with('success', 'Especialidad creada correctamente.');
    }

    public function show(Especialidad $especialidad)
    {
        return view('especialidades.show', compact('especialidad'));
    }

    public function edit(Especialidad $especialidad)
    {
        return view('especialidades.edit', compact('especialidad'));
    }

    public function update(EspecialidadRequest $request, Especialidad $especialidad)
    {
        $especialidad->update($request->validated());
        return redirect()->route('especialidades.index')->with('success', 'Especialidad actualizada correctamente.');
    }

    public function destroy(Especialidad $especialidad)
    {
        $especialidad->delete();
        return redirect()->route('especialidades.index')->with('success', 'Especialidad eliminada correctamente.');
    }
}
