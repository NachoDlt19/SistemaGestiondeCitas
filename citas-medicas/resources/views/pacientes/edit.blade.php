@extends('layouts.app')

@section('content')
    <h2>Editar paciente</h2>
    <form action="{{ route('pacientes.update', $paciente) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nombres</label><input type="text" name="nombres" value="{{ old('nombres', $paciente->nombres) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Apellidos</label><input type="text" name="apellidos" value="{{ old('apellidos', $paciente->apellidos) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">CI</label><input type="text" name="ci" value="{{ old('ci', $paciente->ci) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Fecha nacimiento</label><input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $paciente->fecha_nacimiento) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Sexo</label><select name="sexo" class="form-select"><option value="M" {{ old('sexo', $paciente->sexo)=='M' ? 'selected' : '' }}>Masculino</option><option value="F" {{ old('sexo', $paciente->sexo)=='F' ? 'selected' : '' }}>Femenino</option><option value="Otro" {{ old('sexo', $paciente->sexo)=='Otro' ? 'selected' : '' }}>Otro</option></select></div>
            <div class="col-md-6"><label class="form-label">Teléfono</label><input type="text" name="telefono" value="{{ old('telefono', $paciente->telefono) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Correo</label><input type="email" name="correo" value="{{ old('correo', $paciente->correo) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Contraseña (opcional)</label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Confirmar contraseña</label><input type="password" name="password_confirmation" class="form-control"></div>
            <div class="col-12"><label class="form-label">Dirección</label><textarea name="direccion" class="form-control">{{ old('direccion', $paciente->direccion) }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Fecha registro</label><input type="date" name="fecha_registro" value="{{ old('fecha_registro', $paciente->fecha_registro) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Estado</label><select name="estado" class="form-select"><option value="Activo" {{ old('estado', $paciente->estado)=='Activo' ? 'selected' : '' }}>Activo</option><option value="Inactivo" {{ old('estado', $paciente->estado)=='Inactivo' ? 'selected' : '' }}>Inactivo</option></select></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Actualizar</button> <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Cancelar</a></div>
    </form>
@endsection
