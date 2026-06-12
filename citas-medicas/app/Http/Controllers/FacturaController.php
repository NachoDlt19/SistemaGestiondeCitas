<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacturaRequest;
use App\Models\Factura;
use App\Models\Paciente;
use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        $search = request('search');
        $facturas = Factura::with('paciente')
            ->when($search, fn($query) => $query->where('descripcion', 'like', "%{$search}%")
                ->orWhereHas('paciente', fn($sub) => $sub->where('nombres', 'like', "%{$search}%")->orWhere('apellidos', 'like', "%{$search}%")))
            ->latest('fecha')
            ->paginate(10)
            ->withQueryString();

        return view('facturas.index', compact('facturas', 'search'));
    }

    public function create()
    {
        $pacientes = Paciente::orderBy('nombres')->get();

        // Optional prefill values when creating a factura from a historial or receta
        $prefillPaciente = request('paciente');
        $prefillDescripcion = request('descripcion');
        $prefillMonto = request('monto');

        return view('facturas.create', compact('pacientes', 'prefillPaciente', 'prefillDescripcion', 'prefillMonto'));
    }

    public function store(FacturaRequest $request)
    {
        Factura::create($request->validated());
        return redirect()->route('facturas.index')->with('success', 'Factura creada correctamente.');
    }

    public function show(Factura $factura)
    {
        $factura->load('paciente');
        return view('facturas.show', compact('factura'));
    }

    public function edit(Factura $factura)
    {
        $pacientes = Paciente::orderBy('nombres')->get();
        return view('facturas.edit', compact('factura', 'pacientes'));
    }

    public function update(FacturaRequest $request, Factura $factura)
    {
        $factura->update($request->validated());
        return redirect()->route('facturas.index')->with('success', 'Factura actualizada correctamente.');
    }

    public function destroy(Factura $factura)
    {
        $factura->delete();
        return redirect()->route('facturas.index')->with('success', 'Factura eliminada correctamente.');
    }

    /**
     * Mark factura as paid without requiring full FacturaRequest validation.
     */
    public function pagar(Request $request, Factura $factura)
    {
        $data = [];
        if ($request->has('monto')) {
            $data['monto'] = $request->input('monto');
        }
        if ($request->has('descripcion')) {
            $data['descripcion'] = $request->input('descripcion');
        }
        if ($request->has('fecha')) {
            $data['fecha'] = $request->input('fecha');
        }
        if ($request->has('id_paciente')) {
            $data['id_paciente'] = $request->input('id_paciente');
        }
        $data['estado_pago'] = 'Pagado';

        $factura->update($data);

        return redirect()->route('facturas.show', $factura)->with('success', 'Factura marcada como pagada.');
    }
}
