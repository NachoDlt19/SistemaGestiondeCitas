@extends('layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title">Panel Médico</h1>
                    <p>Bienvenido, {{ auth()->user()->name }}. Aquí tienes tus citas programadas.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Citas asignadas</h2>

                    @if($citas->isEmpty())
                        <div class="alert alert-info">No tienes citas asignadas todavía.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Paciente</th>
                                        <th>Motivo</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($citas as $cita)
                                        <tr>
                                            <td>{{ $cita->fecha }}</td>
                                            <td>{{ $cita->hora }}</td>
                                            <td>{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</td>
                                            <td>{{ $cita->motivo }}</td>
                                            <td>{{ $cita->estado }}</td>
                                            <td>
                                                @if($cita->estado !== 'Atendido')
                                                    <form action="{{ route('medico.citas.atender', $cita) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button class="btn btn-sm btn-success">Marcar como atendido</button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('medico.citas.pendiente', $cita) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button class="btn btn-sm btn-secondary">Marcar como pendiente</button>
                                                    </form>
                                                @endif
                                                <a href="{{ route('medico.receta.crear', $cita) }}" class="btn btn-sm btn-primary">Generar receta</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
