@extends('layouts.app')

@section('content')
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
        .receta-box { border: 1px solid #333; padding: 18px; margin: 20px auto; max-width: 720px; }
        .receta-header { text-align: center; margin-bottom: 12px; }
        .receta-section { margin-bottom: 10px; }
        .receta-med { font-weight: 700; }
    </style>

    <div class="receta-box">
        <div class="receta-header">
            <h3>RECETA MÉDICA</h3>
            <div>{{ config('app.name') }}</div>
        </div>

        <div class="receta-section">
            <strong>Paciente:</strong> {{ $receta->historial->paciente->nombres }} {{ $receta->historial->paciente->apellidos }}<br>
            <strong>Fecha:</strong> {{ $receta->fecha }}
        </div>

        <div class="receta-section">
            <strong>Medicamentos:</strong>
            <div class="receta-med">{!! nl2br(e($receta->medicamentos)) !!}</div>
        </div>

        <div class="receta-section">
            <strong>Indicaciones:</strong>
            <div>{!! nl2br(e($receta->indicaciones)) !!}</div>
        </div>

        <div class="receta-section" style="margin-top:30px;">
            <div style="float:right; text-align:center;">
                ___________________________<br>
                Firma médico
            </div>
            <div style="clear:both"></div>
        </div>
    </div>

    <div class="text-center no-print mt-3">
        <button class="btn btn-primary" onclick="window.print()">Imprimir receta</button>
        <a href="{{ route('recetas.show', $receta) }}" class="btn btn-secondary">Volver</a>
    </div>
@endsection
