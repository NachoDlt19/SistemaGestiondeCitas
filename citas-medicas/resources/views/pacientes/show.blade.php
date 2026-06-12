@extends('layouts.app')

@section('content')
    <h2>Detalle del paciente</h2>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $paciente->nombres }} {{ $paciente->apellidos }}</p>
            <p><strong>CI:</strong> {{ $paciente->ci }}</p>
            <p><strong>Fecha nacimiento:</strong> {{ $paciente->fecha_nacimiento }}</p>
            <p><strong>Sexo:</strong> {{ $paciente->sexo }}</p>
            <p><strong>Correo:</strong> {{ $paciente->correo }}</p>
            <p><strong>Teléfono:</strong> {{ $paciente->telefono }}</p>
            <p><strong>Dirección:</strong> {{ $paciente->direccion }}</p>
            <p><strong>Fecha registro:</strong> {{ $paciente->fecha_registro }}</p>
            <p><strong>Estado:</strong> {{ $paciente->estado }}</p>
        </div>
    </div>
    <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Volver</a>
@endsection
