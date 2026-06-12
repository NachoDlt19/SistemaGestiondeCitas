<?php

namespace App\Http\Controllers;

use App\Http\Requests\PacienteRequest;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PacienteController extends Controller
{
    public function index()
    {
        $search = request('search');
        $pacientes = Paciente::when($search, fn($query) => $query->where(function ($sub) use ($search) {
            $sub->where('nombres', 'like', "%{$search}%")
                ->orWhere('apellidos', 'like', "%{$search}%")
                ->orWhere('ci', 'like', "%{$search}%");
        }))->latest('id_paciente')->paginate(10)->withQueryString();

        return view('pacientes.index', compact('pacientes', 'search'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(PacienteRequest $request)
    {
        $validated = $request->validated();
        $paciente = Paciente::create($validated);

        User::updateOrCreate(
            ['paciente_id' => $paciente->id_paciente, 'role' => 'paciente'],
            [
                'name' => $validated['nombres'] . ' ' . $validated['apellidos'],
                'email' => $validated['correo'],
                'password' => Hash::make($validated['password']),
                'paciente_id' => $paciente->id_paciente,
            ]
        );

        return redirect()->route('pacientes.index')->with('success', 'Paciente creado correctamente.');
    }

    public function show(Paciente $paciente)
    {
        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(PacienteRequest $request, Paciente $paciente)
    {
        $validated = $request->validated();
        $paciente->update($validated);

        $user = User::firstOrNew(['paciente_id' => $paciente->id_paciente, 'role' => 'paciente']);
        $user->name = $validated['nombres'] . ' ' . $validated['apellidos'];
        $user->email = $validated['correo'];
        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->paciente_id = $paciente->id_paciente;
        $user->save();

        return redirect()->route('pacientes.index')->with('success', 'Paciente actualizado correctamente.');
    }

    public function destroy(Paciente $paciente)
    {
        $paciente->delete();
        return redirect()->route('pacientes.index')->with('success', 'Paciente eliminado correctamente.');
    }
}
