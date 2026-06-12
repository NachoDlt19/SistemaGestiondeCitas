@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Médicos</h2>
        <a href="{{ route('medicos.create') }}" class="btn btn-primary">Nuevo médico</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Buscar médico" value="{{ $search }}">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Buscar</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nombre completo</th>
                    <th>Especialidad</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicos as $medico)
                    <tr>
                        <td>{{ $loop->iteration + ($medicos->currentPage() - 1) * $medicos->perPage() }}</td>
                        <td>{{ $medico->nombres }} {{ $medico->apellidos }}</td>
                        <td>{{ $medico->especialidad }}</td>
                        <td>{{ $medico->correo }}</td>
                        <td>{{ $medico->telefono }}</td>
                        <td>{{ $medico->estado }}</td>
                        <td>
                            <a href="{{ route('medicos.show', $medico) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('medicos.edit', $medico) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('medicos.destroy', $medico) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este médico?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">No hay médicos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $medicos->links() }}
@endsection
