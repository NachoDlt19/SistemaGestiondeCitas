@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Historial Clínico</h2>
        <a href="{{ route('historiales.create') }}" class="btn btn-primary">Nuevo historial</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6"><input type="text" name="search" class="form-control" placeholder="Buscar por paciente" value="{{ $search }}"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>#</th><th>Paciente</th><th>Fecha</th><th>Diagnóstico</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse($historiales as $historial)
                    <tr>
                        <td>{{ $historial->id_historial }}</td>
                        <td>{{ $historial->paciente->nombres }} {{ $historial->paciente->apellidos }}</td>
                        <td>{{ $historial->fecha }}</td>
                        <td>{{ Str::limit($historial->diagnostico, 60) }}</td>
                        <td>
                            <a href="{{ route('historiales.show', $historial) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('historiales.edit', $historial) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('historiales.destroy', $historial) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este historial?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No hay historiales registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $historiales->links() }}
@endsection
