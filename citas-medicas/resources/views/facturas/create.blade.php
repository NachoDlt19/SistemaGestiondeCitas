@extends('layouts.app')

@section('content')
    <h2>Registrar factura</h2>
    <form action="{{ route('facturas.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Paciente</label>
                <select name="id_paciente" class="form-select">
                    <option value="">Seleccione paciente</option>
                    @foreach($pacientes as $paciente)
                        <option value="{{ $paciente->id_paciente }}" {{ (old('id_paciente') == $paciente->id_paciente || (isset($prefillPaciente) && $prefillPaciente == $paciente->id_paciente)) ? 'selected' : '' }}>{{ $paciente->nombres }} {{ $paciente->apellidos }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">Fecha</label><input type="date" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Monto</label><input type="number" step="0.01" name="monto" value="{{ old('monto', isset($prefillMonto) ? $prefillMonto : '') }}" class="form-control"></div>
            <div class="col-12"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control">{{ old('descripcion', isset($prefillDescripcion) ? $prefillDescripcion : '') }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Estado pago</label><select name="estado_pago" class="form-select"><option value="Pendiente" selected>Pendiente</option><option value="Pagado" {{ old('estado_pago')=='Pagado' ? 'selected' : '' }}>Pagado</option><option value="Anulado" {{ old('estado_pago')=='Anulado' ? 'selected' : '' }}>Anulado</option></select></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Guardar</button> <a href="{{ route('facturas.index') }}" class="btn btn-secondary">Cancelar</a></div>
    </form>
@endsection
