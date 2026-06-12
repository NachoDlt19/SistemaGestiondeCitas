@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Citas</h2>
        <a href="{{ route('citas.create') }}" class="btn btn-primary">Registrar cita</a>
    </div>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6"><input type="text" name="search" class="form-control" placeholder="Buscar por paciente o médico" value="{{ $search }}"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>#</th><th>Paciente</th><th>Médico</th><th>Fecha</th><th>Hora</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse($citas as $cita)
                    <tr>
                        <td>{{ $loop->iteration + ($citas->currentPage() - 1) * $citas->perPage() }}</td>
                        <td>{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</td>
                        <td>{{ $cita->medico->nombres }} {{ $cita->medico->apellidos }}</td>
                        <td>{{ $cita->fecha }}</td>
                        <td>{{ $cita->hora }}</td>
                        <td>{{ $cita->estado }}</td>
                        <td>
                            @if($cita->estado !== 'Atendido')
                                <form action="{{ route('citas.atender', $cita) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success" onclick="return confirm('Marcar como atendida?')">Marcar como atendido</button>
                                </form>
                            @endif
                            <a href="{{ route('citas.edit', $cita) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('citas.cancelar', $cita) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Cancelar esta cita?');">
                                @csrf
                                <button class="btn btn-sm btn-danger">Cancelar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">No hay citas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $citas->links() }}
@endsection
