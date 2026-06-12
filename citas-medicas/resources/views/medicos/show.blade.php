@extends('layouts.app')

@section('content')
    <h2>Detalle del médico</h2>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $medico->nombres }} {{ $medico->apellidos }}</p>
            <p><strong>Especialidad:</strong> {{ $medico->especialidad }}</p>
            <p><strong>Correo:</strong> {{ $medico->correo }}</p>
            <p><strong>Teléfono:</strong> {{ $medico->telefono }}</p>
            <p><strong>Dirección:</strong> {{ $medico->direccion }}</p>
            <p><strong>Fecha de registro:</strong> {{ $medico->fecha_registro }}</p>
            <p><strong>Estado:</strong> {{ $medico->estado }}</p>
        </div>
    </div>
    <a href="{{ route('medicos.edit', $medico) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('medicos.index') }}" class="btn btn-secondary">Volver</a>
@endsection
