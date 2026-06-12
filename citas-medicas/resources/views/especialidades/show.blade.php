@extends('layouts.app')

@section('content')
    <h2>Detalle de especialidad</h2>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $especialidad->nombre }}</p>
            <p><strong>Descripción:</strong> {{ $especialidad->descripcion }}</p>
            <p><strong>Estado:</strong> {{ $especialidad->estado }}</p>
        </div>
    </div>
    <a href="{{ route('especialidades.edit', $especialidad) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('especialidades.index') }}" class="btn btn-secondary">Volver</a>
@endsection
