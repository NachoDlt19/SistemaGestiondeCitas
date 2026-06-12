<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PacienteRequest;
use App\Models\Paciente;
use Illuminate\Http\JsonResponse;

class PacienteApiController extends Controller
{
    public function index(): JsonResponse
    {
        $pacientes = Paciente::orderByDesc('id_paciente')->paginate(15);
        return response()->json($pacientes);
    }

    public function store(PacienteRequest $request): JsonResponse
    {
        $paciente = Paciente::create($request->validated());
        return response()->json(['message' => 'Paciente creado', 'data' => $paciente], 201);
    }

    public function show(Paciente $paciente): JsonResponse
    {
        return response()->json($paciente);
    }

    public function update(PacienteRequest $request, Paciente $paciente): JsonResponse
    {
        $paciente->update($request->validated());
        return response()->json(['message' => 'Paciente actualizado', 'data' => $paciente]);
    }

    public function destroy(Paciente $paciente): JsonResponse
    {
        $paciente->delete();
        return response()->json(['message' => 'Paciente eliminado']);
    }
}
