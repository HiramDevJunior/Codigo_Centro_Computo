@extends('layouts.app')

@section('title', 'Editar Ubicación')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Editar ubicación</h1>
    <a href="{{ route('ubicaciones.index') }}" class="btn btn-secondary">Volver</a>
</div>

<form action="{{ route('ubicaciones.update', $ubicacion) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nombre_area" class="form-label">Nombre del área</label>
        <input type="text" name="nombre_area" id="nombre_area" value="{{ old('nombre_area', $ubicacion->nombre_area) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="capacidad" class="form-label">Capacidad</label>
        <input type="number" name="capacidad" id="capacidad" value="{{ old('capacidad', $ubicacion->capacidad) }}" class="form-control" required min="1">
    </div>
    <button class="btn btn-primary">Actualizar</button>
</form>
@endsection
