@extends('layouts.app')

@section('content')
    <h2>Detalle de cita</h2>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Paciente:</strong> {{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</p>
            <p><strong>Médico:</strong> {{ $cita->medico->nombres }} {{ $cita->medico->apellidos }}</p>
            <p><strong>Fecha:</strong> {{ $cita->fecha }}</p>
            <p><strong>Hora:</strong> {{ $cita->hora }}</p>
            <p><strong>Estado:</strong> {{ $cita->estado }}</p>
            <p><strong>Motivo:</strong> {{ $cita->motivo }}</p>
        </div>
    </div>
    <div class="mb-3">
        <a href="{{ route('citas.edit', $cita) }}" class="btn btn-warning">Editar</a>
        <a href="{{ route('citas.index') }}" class="btn btn-secondary">Volver</a>
    </div>
    <form action="{{ route('citas.update', $cita) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Cancelar esta cita?');">
        @csrf
        @method('PUT')
        <input type="hidden" name="id_paciente" value="{{ $cita->id_paciente }}">
        <input type="hidden" name="id_medico" value="{{ $cita->id_medico }}">
        <input type="hidden" name="fecha" value="{{ $cita->fecha }}">
        <input type="hidden" name="hora" value="{{ $cita->hora }}">
        <input type="hidden" name="motivo" value="{{ $cita->motivo }}">
        <input type="hidden" name="estado" value="Cancelada">
        <button class="btn btn-danger">Cancelar cita</button>
    </form>
@endsection
