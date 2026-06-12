<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecetaRequest;
use App\Models\Cita;
use App\Models\Historial;
use App\Models\Receta;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    public function index()
    {
        $search = request('search');
        $recetas = Receta::with('historial')
            ->when($search, fn($query) => $query->whereHas('historial', fn($sub) => $sub->where('diagnostico', 'like', "%{$search}%")))
            ->latest('fecha')
            ->paginate(10)
            ->withQueryString();

        return view('recetas.index', compact('recetas', 'search'));
    }

    public function create()
    {
        $citaId = request('cita');
        if ($citaId) {
            $cita = Cita::with('paciente')->find($citaId);
            if ($cita) {
                // try to find latest historial for this paciente
                $historial = Historial::where('id_paciente', $cita->id_paciente)->orderByDesc('fecha')->first();
                if (! $historial) {
                    // create a minimal historial so receta can be linked
                    $historial = Historial::create([
                        'id_paciente' => $cita->id_paciente,
                        'fecha' => now()->toDateString(),
                        'diagnostico' => 'Consulta (generado desde cita #' . $cita->id_cita . ')',
                        'tratamiento' => '',
                        'observaciones' => '',
                    ]);
                }

                $historiales = collect([$historial->load('paciente')]);
            } else {
                $historiales = Historial::with('paciente')->orderByDesc('fecha')->get();
            }
        } else {
            $historiales = Historial::with('paciente')->orderByDesc('fecha')->get();
        }

        // return medico-specific view when the user is a medico
        if (auth()->check() && auth()->user()->role === 'medico') {
            return view('medico.recetas.create', compact('historiales'));
        }

        return view('recetas.create', compact('historiales'));
    }

    public function store(RecetaRequest $request)
    {
        $receta = Receta::create($request->validated());

        // If the user is a medico, redirect to the medico view of the receta, else admin index
        if (auth()->check() && auth()->user()->role === 'medico') {
            return redirect()->route('medico.recetas.show', $receta)->with('success', 'Receta creada correctamente.');
        }

        return redirect()->route('recetas.index')->with('success', 'Receta médica creada correctamente.');
    }

    public function show(Receta $receta)
    {
        $receta->load(['historial.paciente']);
        return view('recetas.show', compact('receta'));
    }

    public function edit(Receta $receta)
    {
        $historiales = Historial::with('paciente')->orderByDesc('fecha')->get();
        return view('recetas.edit', compact('receta', 'historiales'));
    }

    public function update(RecetaRequest $request, Receta $receta)
    {
        $receta->update($request->validated());
        return redirect()->route('recetas.index')->with('success', 'Receta médica actualizada correctamente.');
    }

    public function destroy(Receta $receta)
    {
        $receta->delete();
        return redirect()->route('recetas.index')->with('success', 'Receta médica eliminada correctamente.');
    }

    /**
     * Render a printable view of the receta.
     */
    public function print(Receta $receta)
    {
        $receta->load(['historial.paciente']);
        return view('recetas.print', compact('receta'));
    }

    /**
     * Printable view lookup by numeric id (uses custom primary key `id_receta`).
     */
    public function printById($id)
    {
        $receta = Receta::where('id_receta', $id)->with('historial.paciente')->firstOrFail();
        return view('recetas.print', compact('receta'));
    }

    /**
     * Show a page where medico can select which cita to create a receta from.
     */
    public function selectCita()
    {
        $medico = auth()->user()->medico;
        $citas = $medico ? $medico->citas()->with('paciente')->where('estado', '!=', 'Cancelado')->orderBy('fecha')->orderBy('hora')->get() : collect();
        return view('medico.recetas.select-cita', compact('citas'));
    }

    /**
     * Create form for receta from a specific cita.
     */
    public function createFromCita(Cita $cita)
    {
        // Verify the cita belongs to this doctor
        $medico = auth()->user()->medico;
        if (! $medico || $cita->id_medico !== $medico->id_medico) {
            abort(403, 'No tienes permiso para acceder a esta cita.');
        }

        // Get or create historial for the patient
        $historial = Historial::where('id_paciente', $cita->id_paciente)->orderByDesc('fecha')->first();
        if (! $historial) {
            $historial = Historial::create([
                'id_paciente' => $cita->id_paciente,
                'fecha' => now()->toDateString(),
                'diagnostico' => 'Consulta (generado desde cita #' . $cita->id_cita . ')',
                'tratamiento' => '',
                'observaciones' => '',
            ]);
        }

        $historiales = collect([$historial->load('paciente')]);
        return view('medico.recetas.create', compact('historiales', 'cita'));
    }

    /**
     * Create a receta automatically from a cita and redirect to the printable view.
     */
    public function generateFromCita(Cita $cita)
    {
        $medico = auth()->user()->medico;
        if (! $medico || $cita->id_medico !== $medico->id_medico) {
            abort(403, 'No tienes permiso para acceder a esta cita.');
        }

        $historial = Historial::where('id_paciente', $cita->id_paciente)->orderByDesc('fecha')->first();
        if (! $historial) {
            $historial = Historial::create([
                'id_paciente' => $cita->id_paciente,
                'fecha' => now()->toDateString(),
                'diagnostico' => 'Consulta (generado desde cita #' . $cita->id_cita . ')',
                'tratamiento' => '',
                'observaciones' => '',
            ]);
        }

        $receta = Receta::create([
            'id_historial' => $historial->id_historial,
            'medicamentos' => '',
            'indicaciones' => '',
            'fecha' => now()->toDateString(),
        ]);

        return redirect()->route('medico.recetas.print', $receta);
    }
}
