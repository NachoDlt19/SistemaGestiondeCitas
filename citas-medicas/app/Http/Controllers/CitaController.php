<?php

namespace App\Http\Controllers;

use App\Http\Requests\CitaRequest;
use App\Models\Cita;
use App\Models\Factura;
use App\Models\Medico;
use App\Models\Paciente;
use Carbon\Carbon;

class CitaController extends Controller
{
    public function index()
    {
        $search = request('search');
        $citas = Cita::with(['paciente', 'medico'])
            ->when($search, fn($query) => $query->whereHas('paciente', fn($sub) => $sub->where('nombres', 'like', "%{$search}%")->orWhere('apellidos', 'like', "%{$search}%"))
                ->orWhereHas('medico', fn($sub) => $sub->where('nombres', 'like', "%{$search}%")->orWhere('apellidos', 'like', "%{$search}%")))
            ->latest('fecha')
            ->paginate(10)
            ->withQueryString();

        return view('citas.index', compact('citas', 'search'));
    }

    public function create()
    {
        $pacientes = Paciente::orderBy('nombres')->get();
        $medicos = Medico::orderBy('nombres')->get();
        return view('citas.create', compact('pacientes', 'medicos'));
    }

    public function store(CitaRequest $request)
    {
        Cita::create($request->validated());
        return redirect()->route('citas.index')->with('success', 'Cita registrada correctamente.');
    }

    public function show(Cita $cita)
    {
        $cita->load(['paciente', 'medico']);
        return view('citas.show', compact('cita'));
    }

    public function edit(Cita $cita)
    {
        $pacientes = Paciente::orderBy('nombres')->get();
        $medicos = Medico::orderBy('nombres')->get();
        return view('citas.edit', compact('cita', 'pacientes', 'medicos'));
    }

    public function update(CitaRequest $request, Cita $cita)
    {
        $cita->update($request->validated());
        return redirect()->route('citas.index')->with('success', 'Cita actualizada correctamente.');
    }

    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index')->with('success', 'Cita eliminada correctamente.');
    }

    public function atender(Cita $cita)
    {
        // marcar cita como atendida
        $cita->estado = 'Atendido';
        $cita->save();

        // crear factura pendiente asociada al paciente de la cita
        $factura = Factura::create([
            'id_paciente' => $cita->id_paciente,
            'fecha' => Carbon::now()->toDateString(),
            'monto' => 0,
            'descripcion' => 'Consulta - Cita #' . $cita->id_cita . ' - ' . ($cita->motivo ?? 'Consulta'),
            'estado_pago' => 'Pendiente',
        ]);

        return redirect()->route('facturas.edit', $factura)->with('success', 'Cita marcada como atendida. Complete el monto para emitir la factura.');
    }

    public function cancelar(Cita $cita)
    {
        $cita->estado = 'Cancelado';
        $cita->save();
        return redirect()->route('citas.index')->with('success', 'Cita cancelada correctamente.');
    }

    public function pendiente(Cita $cita)
    {
        $cita->estado = 'Pendiente';
        $cita->save();
        return redirect()->route('medico.dashboard')->with('success', 'Cita marcada como pendiente.');
    }
}
