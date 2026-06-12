@extends('layouts.app')

@section('content')
    <h2>Detalle del historial</h2>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Paciente:</strong> {{ $historial->paciente->nombres }} {{ $historial->paciente->apellidos }}</p>
            <p><strong>Fecha:</strong> {{ $historial->fecha }}</p>
            <p><strong>Diagnóstico:</strong> {{ $historial->diagnostico }}</p>
            <p><strong>Tratamiento:</strong> {{ $historial->tratamiento }}</p>
            <p><strong>Observaciones:</strong> {{ $historial->observaciones }}</p>
        </div>
    </div>
    <div class="mb-3"><a href="{{ route('historiales.edit', $historial) }}" class="btn btn-warning">Editar</a> <a href="{{ route('historiales.index') }}" class="btn btn-secondary">Volver</a></div>
    <div class="mb-3">
        <a href="{{ route('facturas.create', ['paciente' => $historial->id_paciente, 'descripcion' => 'Consulta: ' . $historial->diagnostico]) }}" class="btn btn-primary">Generar factura</a>
    </div>
    <div class="card">
        <div class="card-header">Recetas relacionadas</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>#</th><th>Fecha</th><th>Medicamentos</th><th>Indicaciones</th></tr></thead>
                    <tbody>
                        @forelse($historial->recetas as $receta)
                            <tr>
                                <td>{{ $receta->id_receta }}</td>
                                <td>{{ $receta->fecha }}</td>
                                <td>{{ Str::limit($receta->medicamentos, 80) }}</td>
                                <td>{{ Str::limit($receta->indicaciones, 80) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">No hay recetas registradas para este historial.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
