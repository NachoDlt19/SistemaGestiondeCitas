@extends('layouts.app')

@section('content')
    <h2>Detalle de receta</h2>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Historial:</strong> {{ $receta->historial->diagnostico }}</p>
            <p><strong>Paciente:</strong> {{ $receta->historial->paciente->nombres }} {{ $receta->historial->paciente->apellidos }}</p>
            <p><strong>Fecha:</strong> {{ $receta->fecha }}</p>
            <p><strong>Medicamentos:</strong> {{ $receta->medicamentos }}</p>
            <p><strong>Indicaciones:</strong> {{ $receta->indicaciones }}</p>
        </div>
    </div>
    <a href="{{ route('recetas.edit', $receta) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('medico.recetas.print', $receta) }}" target="_blank" class="btn btn-outline-primary">Imprimir receta</a>
    <a href="{{ route('medico.dashboard') }}" class="btn btn-secondary">Volver</a>
@endsection
