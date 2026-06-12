@extends('layouts.app')

@section('content')
    <h2>Editar receta médica</h2>
    <form action="{{ route('recetas.update', $receta) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Historial</label><select name="id_historial" class="form-select"><option value="">Seleccione historial</option>@foreach($historiales as $historial)<option value="{{ $historial->id_historial }}" {{ old('id_historial', $receta->id_historial) == $historial->id_historial ? 'selected' : '' }}>{{ $historial->paciente->nombres }} {{ $historial->paciente->apellidos }} - {{ $historial->fecha }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Fecha</label><input type="date" name="fecha" value="{{ old('fecha', $receta->fecha) }}" class="form-control"></div>
            <div class="col-12"><label class="form-label">Medicamentos</label><textarea name="medicamentos" class="form-control">{{ old('medicamentos', $receta->medicamentos) }}</textarea></div>
            <div class="col-12"><label class="form-label">Indicaciones</label><textarea name="indicaciones" class="form-control">{{ old('indicaciones', $receta->indicaciones) }}</textarea></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Actualizar</button> <a href="{{ route('recetas.index') }}" class="btn btn-secondary">Cancelar</a></div>
    </form>
@endsection
