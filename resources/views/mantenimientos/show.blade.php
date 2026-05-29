@extends('layouts.app')

@section('title', 'Detalle Mantenimiento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Detalle del mantenimiento</h1>
    <a href="{{ route('mantenimientos.index') }}" class="btn btn-secondary">Volver</a>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $mantenimiento->tipo_mantenimiento }} - {{ $mantenimiento->fecha_mantenimiento }}</h5>
        <p class="card-text"><strong>Equipo:</strong> {{ $mantenimiento->equipo->tipo_equipo ?? 'Equipo eliminado' }} - {{ $mantenimiento->equipo->num_serie ?? '' }}</p>
        <p class="card-text"><strong>Descripción de la falla:</strong><br>{{ $mantenimiento->descripcion_falla ?? '-' }}</p>
        <p class="card-text"><strong>Acciones realizadas:</strong><br>{{ $mantenimiento->acciones_realizadas ?? '-' }}</p>
        <p class="card-text"><strong>ID mantenimiento:</strong> {{ $mantenimiento->id_mantenimiento }}</p>
    </div>
</div>
@endsection
