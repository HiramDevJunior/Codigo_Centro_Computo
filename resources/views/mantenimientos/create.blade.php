@extends('layouts.app')

@section('title', 'Registrar Mantenimiento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Registrar mantenimiento</h1>
    <a href="{{ route('mantenimientos.index') }}" class="btn btn-secondary">Volver</a>
</div>

<form action="{{ route('mantenimientos.store') }}" method="POST">
    @csrf
    <div class="row gy-3">
        <div class="col-md-6">
            <label for="id_equipo" class="form-label">Equipo</label>
            <select name="id_equipo" id="id_equipo" class="form-select" required>
                <option value="">Seleccione un equipo</option>
                @foreach($equipos as $equipo)
                    <option value="{{ $equipo->id_equipo }}" {{ old('id_equipo') == $equipo->id_equipo ? 'selected' : '' }}>{{ $equipo->tipo_equipo }} - {{ $equipo->num_serie }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="tipo_mantenimiento" class="form-label">Tipo de mantenimiento</label>
            <select name="tipo_mantenimiento" id="tipo_mantenimiento" class="form-select" required>
                <option value="">Seleccione</option>
                <option value="Preventivo" {{ old('tipo_mantenimiento') == 'Preventivo' ? 'selected' : '' }}>Preventivo</option>
                <option value="Correctivo" {{ old('tipo_mantenimiento') == 'Correctivo' ? 'selected' : '' }}>Correctivo</option>
            </select>
        </div>
        <div class="col-12">
            <label for="descripcion_falla" class="form-label">Descripción de la falla</label>
            <textarea name="descripcion_falla" id="descripcion_falla" class="form-control">{{ old('descripcion_falla') }}</textarea>
        </div>
        <div class="col-12">
            <label for="acciones_realizadas" class="form-label">Acciones realizadas</label>
            <textarea name="acciones_realizadas" id="acciones_realizadas" class="form-control">{{ old('acciones_realizadas') }}</textarea>
        </div>
        <div class="col-md-6">
            <label for="fecha_mantenimiento" class="form-label">Fecha de mantenimiento</label>
            <input type="date" name="fecha_mantenimiento" id="fecha_mantenimiento" value="{{ old('fecha_mantenimiento') }}" class="form-control" required>
        </div>
    </div>
    <button class="btn btn-primary mt-3">Guardar</button>
</form>
@endsection
