@extends('layouts.app')

@section('title', 'Detalle Equipo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Detalle del equipo</h1>
    <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Volver</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title">{{ $equipo->tipo_equipo }} - {{ $equipo->num_serie }}</h5>
        <p class="card-text"><strong>Marca:</strong> {{ $equipo->marca }}</p>
        <p class="card-text"><strong>Modelo:</strong> {{ $equipo->modelo }}</p>
        <p class="card-text"><strong>Ubicación:</strong> {{ $equipo->ubicacion->nombre_area ?? 'Sin ubicación' }}</p>
        <p class="card-text"><strong>Estado:</strong> {{ $equipo->estado }}</p>
        <p class="card-text"><strong>Características:</strong><br>{{ $equipo->caracteristicas }}</p>
    </div>
</div>

<div class="card">
    <div class="card-header">Mantenimientos</div>
    <div class="card-body">
        @if($equipo->mantenimientos->isEmpty())
            <p class="mb-0">No se han registrado mantenimientos para este equipo.</p>
        @else
            <ul class="list-group">
                @foreach($equipo->mantenimientos as $mantenimiento)
                    <li class="list-group-item">
                        <strong>{{ $mantenimiento->tipo_mantenimiento }}</strong> - {{ $mantenimiento->fecha_mantenimiento }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
