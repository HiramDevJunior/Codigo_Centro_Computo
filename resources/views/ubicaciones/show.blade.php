@extends('layouts.app')

@section('title', 'Detalle Ubicación')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Detalle de ubicación</h1>
    <a href="{{ route('ubicaciones.index') }}" class="btn btn-secondary">Volver</a>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $ubicacion->nombre_area }}</h5>
        <p class="card-text"><strong>Capacidad:</strong> {{ $ubicacion->capacidad }}</p>
        <p class="card-text"><strong>ID:</strong> {{ $ubicacion->id_ubicacion }}</p>
    </div>
</div>
@endsection
