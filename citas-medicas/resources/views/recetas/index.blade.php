@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Recetas Médicas</h2>
        <a href="{{ route('recetas.create') }}" class="btn btn-primary">Nueva receta</a>
    </div>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6"><input type="text" name="search" class="form-control" placeholder="Buscar por diagnóstico" value="{{ $search }}"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>#</th><th>Historial</th><th>Fecha</th><th>Medicamentos</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse($recetas as $receta)
                    <tr>
                        <td>{{ $receta->id_receta }}</td>
                        <td>{{ $receta->historial->diagnostico }}</td>
                        <td>{{ $receta->fecha }}</td>
                        <td>{{ Str::limit($receta->medicamentos, 80) }}</td>
                        <td>
                            <a href="{{ route('recetas.show', $receta) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('recetas.edit', $receta) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('recetas.destroy', $receta) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta receta?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No hay recetas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $recetas->links() }}
@endsection
