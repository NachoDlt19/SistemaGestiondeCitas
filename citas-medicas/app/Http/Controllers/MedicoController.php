<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicoRequest;
use App\Models\Especialidad;
use App\Models\Medico;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MedicoController extends Controller
{
    public function index()
    {
        $search = request('search');
        $medicos = Medico::when($search, fn($query) => $query->where(function ($sub) use ($search) {
            $sub->where('nombres', 'like', "%{$search}%")
                ->orWhere('apellidos', 'like', "%{$search}%")
                ->orWhere('especialidad', 'like', "%{$search}%");
        }))->latest('id_medico')->paginate(10)->withQueryString();

        return view('medicos.index', compact('medicos', 'search'));
    }

    public function create()
    {
        $especialidades = Especialidad::orderBy('nombre')->get();
        return view('medicos.create', compact('especialidades'));
    }

    public function store(MedicoRequest $request)
    {
        $validated = $request->validated();
        $medico = Medico::create($validated);

        User::updateOrCreate(
            ['medico_id' => $medico->id_medico, 'role' => 'medico'],
            [
                'name' => 'Dr. ' . $validated['nombres'] . ' ' . $validated['apellidos'],
                'email' => $validated['correo'],
                'password' => Hash::make($validated['password']),
                'medico_id' => $medico->id_medico,
            ]
        );

        return redirect()->route('medicos.index')->with('success', 'Médico creado correctamente.');
    }

    public function show(Medico $medico)
    {
        return view('medicos.show', compact('medico'));
    }

    public function edit(Medico $medico)
    {
        $especialidades = Especialidad::orderBy('nombre')->get();
        return view('medicos.edit', compact('medico', 'especialidades'));
    }

    public function update(MedicoRequest $request, Medico $medico)
    {
        $validated = $request->validated();
        $medico->update($validated);

        $user = User::firstOrNew(['medico_id' => $medico->id_medico, 'role' => 'medico']);
        $user->name = 'Dr. ' . $validated['nombres'] . ' ' . $validated['apellidos'];
        $user->email = $validated['correo'];
        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->medico_id = $medico->id_medico;
        $user->save();

        return redirect()->route('medicos.index')->with('success', 'Médico actualizado correctamente.');
    }

    public function destroy(Medico $medico)
    {
        $medico->delete();
        return redirect()->route('medicos.index')->with('success', 'Médico eliminado correctamente.');
    }
}
