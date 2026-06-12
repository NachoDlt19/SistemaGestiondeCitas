@extends('layouts.app')

@section('content')
    <h2>Editar especialidad</h2>
    <form action="{{ route('especialidades.update', $especialidad) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nombre</label><input type="text" name="nombre" value="{{ old('nombre', $especialidad->nombre) }}" class="form-control"></div>
            <div class="col-12"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control">{{ old('descripcion', $especialidad->descripcion) }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Estado</label><select name="estado" class="form-select"><option value="Activo" {{ old('estado', $especialidad->estado)=='Activo' ? 'selected' : '' }}>Activo</option><option value="Inactivo" {{ old('estado', $especialidad->estado)=='Inactivo' ? 'selected' : '' }}>Inactivo</option></select></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Actualizar</button> <a href="{{ route('especialidades.index') }}" class="btn btn-secondary">Cancelar</a></div>
    </form>
@endsection
