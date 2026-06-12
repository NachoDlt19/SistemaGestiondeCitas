@extends('layouts.app')

@section('content')
    <h2>Editar historial clínico</h2>
    <form action="{{ route('historiales.update', $historial) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Paciente</label><select name="id_paciente" class="form-select"><option value="">Seleccione paciente</option>@foreach($pacientes as $paciente)<option value="{{ $paciente->id_paciente }}" {{ old('id_paciente', $historial->id_paciente) == $paciente->id_paciente ? 'selected' : '' }}>{{ $paciente->nombres }} {{ $paciente->apellidos }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Fecha</label><input type="date" name="fecha" value="{{ old('fecha', $historial->fecha) }}" class="form-control"></div>
            <div class="col-12"><label class="form-label">Diagnóstico</label><textarea name="diagnostico" class="form-control">{{ old('diagnostico', $historial->diagnostico) }}</textarea></div>
            <div class="col-12"><label class="form-label">Tratamiento</label><textarea name="tratamiento" class="form-control">{{ old('tratamiento', $historial->tratamiento) }}</textarea></div>
            <div class="col-12"><label class="form-label">Observaciones</label><textarea name="observaciones" class="form-control">{{ old('observaciones', $historial->observaciones) }}</textarea></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Actualizar</button> <a href="{{ route('historiales.index') }}" class="btn btn-secondary">Cancelar</a></div>
    </form>
@endsection
