@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Especialidades</h2>
        <a href="{{ route('especialidades.create') }}" class="btn btn-primary">Nueva especialidad</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6"><input type="text" name="search" class="form-control" placeholder="Buscar especialidad" value="{{ $search }}"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>#</th><th>Nombre</th><th>Descripción</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse($especialidades as $especialidad)
                    <tr>
                        <td>{{ $especialidad->id_especialidad }}</td>
                        <td>{{ $especialidad->nombre }}</td>
                        <td>{{ Str::limit($especialidad->descripcion, 60) }}</td>
                        <td>{{ $especialidad->estado }}</td>
                        <td>
                            <a href="{{ route('especialidades.show', $especialidad) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('especialidades.edit', $especialidad) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('especialidades.destroy', $especialidad) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta especialidad?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No hay especialidades registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $especialidades->links() }}
@endsection
