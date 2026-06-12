@extends('layouts.app')

@section('content')
    <h2>Editar cita</h2>
    <form action="{{ route('citas.update', $cita) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Paciente</label><select name="id_paciente" class="form-select"><option value="">Seleccione paciente</option>@foreach($pacientes as $paciente)<option value="{{ $paciente->id_paciente }}" {{ old('id_paciente', $cita->id_paciente) == $paciente->id_paciente ? 'selected' : '' }}>{{ $paciente->nombres }} {{ $paciente->apellidos }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Médico</label><select name="id_medico" class="form-select"><option value="">Seleccione médico</option>@foreach($medicos as $medico)<option value="{{ $medico->id_medico }}" {{ old('id_medico', $cita->id_medico) == $medico->id_medico ? 'selected' : '' }}>{{ $medico->nombres }} {{ $medico->apellidos }} ({{ $medico->especialidad }})</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Fecha</label><input type="date" name="fecha" value="{{ old('fecha', $cita->fecha) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Hora</label><input type="time" name="hora" value="{{ old('hora', $cita->hora) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Estado</label><select name="estado" class="form-select"><option value="Pendiente" {{ old('estado', $cita->estado) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option><option value="Confirmada" {{ old('estado', $cita->estado) == 'Confirmada' ? 'selected' : '' }}>Confirmada</option><option value="Atendida" {{ old('estado', $cita->estado) == 'Atendida' ? 'selected' : '' }}>Atendida</option><option value="Cancelada" {{ old('estado', $cita->estado) == 'Cancelada' ? 'selected' : '' }}>Cancelada</option></select></div>
            <div class="col-12"><label class="form-label">Motivo</label><textarea name="motivo" class="form-control">{{ old('motivo', $cita->motivo) }}</textarea></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Actualizar</button> <a href="{{ route('citas.index') }}" class="btn btn-secondary">Cancelar</a></div>
    </form>
@endsection
