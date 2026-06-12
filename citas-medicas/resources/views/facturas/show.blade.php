@extends('layouts.app')

@section('content')
    <h2>Detalle de factura</h2>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Paciente:</strong> {{ $factura->paciente->nombres }} {{ $factura->paciente->apellidos }}</p>
            <p><strong>Fecha:</strong> {{ $factura->fecha }}</p>
            <p><strong>Monto:</strong> {{ number_format($factura->monto, 2) }}</p>
            <p><strong>Descripción:</strong> {{ $factura->descripcion }}</p>
            <p><strong>Estado pago:</strong> {{ $factura->estado_pago }}</p>
        </div>
    </div>
    <a href="{{ route('facturas.edit', $factura) }}" class="btn btn-warning">Editar</a>
    <form action="{{ route('facturas.pagar', $factura) }}" method="POST" class="d-inline">
        @csrf
        <div class="d-inline-flex align-items-center me-2">
            <label class="me-2 mb-0">Monto (Bs)</label>
            <input type="number" step="0.01" name="monto" value="{{ old('monto', $factura->monto) }}" class="form-control form-control-sm" style="width:120px;" />
        </div>
        <input type="hidden" name="estado_pago" value="Pagado">
        <button class="btn btn-success">Marcar como pagado</button>
    </form>
    <a href="{{ route('facturas.index') }}" class="btn btn-secondary">Volver</a>
    <button class="btn btn-outline-primary" onclick="window.print()">Imprimir</button>
@endsection
