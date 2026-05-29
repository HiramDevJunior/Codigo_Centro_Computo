@extends('layouts.app')

@section('title', 'Nuevo Equipo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Agregar equipo</h1>
    <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Volver</a>
</div>

<form action="{{ route('equipos.store') }}" method="POST">
    @csrf
    <div class="row gy-3">
        <div class="col-md-6">
            <label for="tipo_equipo" class="form-label">Tipo de equipo</label>
            <input type="text" name="tipo_equipo" id="tipo_equipo" value="{{ old('tipo_equipo') }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="num_serie" class="form-label">Número de serie</label>
            <input type="text" name="num_serie" id="num_serie" value="{{ old('num_serie') }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" name="marca" id="marca" value="{{ old('marca') }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" name="modelo" id="modelo" value="{{ old('modelo') }}" class="form-control" required>
        </div>
        <div class="col-12">
            <label for="caracteristicas" class="form-label">Características</label>
            <textarea name="caracteristicas" id="caracteristicas" class="form-control">{{ old('caracteristicas') }}</textarea>
        </div>
        <div class="col-md-6">
            <label for="estado" class="form-label">Estado</label>
            <select name="estado" id="estado" class="form-select" required>
                <option value="">Seleccione</option>
                <option value="Disponible" {{ old('estado') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="En uso" {{ old('estado') == 'En uso' ? 'selected' : '' }}>En uso</option>
                <option value="En mantenimiento" {{ old('estado') == 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
                <option value="Dado de baja" {{ old('estado') == 'Dado de baja' ? 'selected' : '' }}>Dado de baja</option>
            </select>
        </div>
        <div class="col-md-6">
            <label for="ubicacion_id" class="form-label">Ubicación</label>
            <select name="ubicacion_id" id="ubicacion_id" class="form-select" required>
                <option value="">Seleccione</option>
                @foreach($ubicaciones as $ubicacion)
                    <option value="{{ $ubicacion->id_ubicacion }}" {{ old('ubicacion_id') == $ubicacion->id_ubicacion ? 'selected' : '' }}>{{ $ubicacion->nombre_area }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <button class="btn btn-primary mt-3">Guardar</button>
</form>
@endsection
