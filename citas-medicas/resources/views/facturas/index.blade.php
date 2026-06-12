@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Facturación</h2>
        <a href="{{ route('facturas.create') }}" class="btn btn-primary">Nueva factura</a>
    </div>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6"><input type="text" name="search" class="form-control" placeholder="Buscar factura, paciente o descripción" value="{{ $search }}"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>#</th><th>Paciente</th><th>Fecha</th><th>Monto</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse($facturas as $factura)
                    <tr>
                        <td>{{ $factura->id_factura }}</td>
                        <td>{{ $factura->paciente->nombres }} {{ $factura->paciente->apellidos }}</td>
                        <td>{{ $factura->fecha }}</td>
                        <td>{{ number_format($factura->monto, 2) }}</td>
                        <td>{{ $factura->estado_pago }}</td>
                        <td>
                            <a href="{{ route('facturas.show', $factura) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('facturas.edit', $factura) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('facturas.destroy', $factura) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta factura?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">No hay facturas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $facturas->links() }}
@endsection
