@extends('layouts.app')

@section('content')
    <h2>Editar médico</h2>
    <form action="{{ route('medicos.update', $medico) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nombres</label><input type="text" name="nombres" value="{{ old('nombres', $medico->nombres) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Apellidos</label><input type="text" name="apellidos" value="{{ old('apellidos', $medico->apellidos) }}" class="form-control"></div>
            <div class="col-md-6">
                <label class="form-label">Especialidad</label>
                <select name="especialidad" class="form-select">
                    <option value="">Seleccione una especialidad</option>
                    @foreach($especialidades as $especialidad)
                        <option value="{{ $especialidad->nombre }}" {{ old('especialidad', $medico->especialidad) == $especialidad->nombre ? 'selected' : '' }}>{{ $especialidad->nombre }}</option>
                    @endforeach
                </select>
                @error('especialidad')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6"><label class="form-label">Teléfono</label><input type="text" name="telefono" value="{{ old('telefono', $medico->telefono) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Correo</label><input type="email" name="correo" value="{{ old('correo', $medico->correo) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Contraseña (opcional)</label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Confirmar contraseña</label><input type="password" name="password_confirmation" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Fecha registro</label><input type="date" name="fecha_registro" value="{{ old('fecha_registro', $medico->fecha_registro) }}" class="form-control"></div>
            <div class="col-12"><label class="form-label">Dirección</label><textarea name="direccion" class="form-control">{{ old('direccion', $medico->direccion) }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Estado</label><select name="estado" class="form-select"><option value="Activo" {{ old('estado', $medico->estado) == 'Activo' ? 'selected' : '' }}>Activo</option><option value="Inactivo" {{ old('estado', $medico->estado) == 'Inactivo' ? 'selected' : '' }}>Inactivo</option></select></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Actualizar</button> <a href="{{ route('medicos.index') }}" class="btn btn-secondary">Cancelar</a></div>
    </form>
@endsection
