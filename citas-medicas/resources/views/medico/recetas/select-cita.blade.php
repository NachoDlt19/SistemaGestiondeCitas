@extends('layouts.app')

@section('content')
    <h2>Seleccionar cita para generar receta</h2>

    @if($citas->isEmpty())
        <div class="alert alert-info">No tienes citas disponibles para generar receta.</div>
        <a href="{{ route('medico.dashboard') }}" class="btn btn-secondary">Volver al panel</a>
    @else
        <div class="list-group">
            @foreach($citas as $cita)
                <a href="{{ route('medico.receta.crear', $cita) }}" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</h5>
                        <small>{{ $cita->fecha }} a las {{ $cita->hora }}</small>
                    </div>
                    <p class="mb-1">{{ $cita->motivo }}</p>
                    <small>Estado: <span class="badge bg-secondary">{{ $cita->estado }}</span></small>
                </a>
            @endforeach
        </div>
    @endif
@endsection
