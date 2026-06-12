@extends('layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title">Panel Principal</h1>
                    <p class="card-text">Resumen de pacientes, médicos, citas y más.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-primary shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total de médicos</h5>
                    <p class="display-6">{{ $totales['medicos'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total de pacientes</h5>
                    <p class="display-6">{{ $totales['pacientes'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-info shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total de citas</h5>
                    <p class="display-6">{{ $totales['citas'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-warning shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Citas pendientes</h5>
                    <p class="display-6">{{ $totales['pendientes'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Citas atendidas</h5>
                    <p class="display-6">{{ $totales['atendidas'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">Últimas citas registradas</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Paciente</th>
                            <th>Médico</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ultimasCitas as $cita)
                            <tr>
                                <td>{{ $cita->id_cita }}</td>
                                <td>{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</td>
                                <td>{{ $cita->medico->nombres }} {{ $cita->medico->apellidos }}</td>
                                <td>{{ $cita->fecha }}</td>
                                <td>{{ $cita->hora }}</td>
                                <td>{{ $cita->estado }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">No hay citas recientes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
