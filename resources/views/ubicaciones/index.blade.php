@extends('layouts.app')

@section('title', 'Ubicaciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ubicaciones</h1>
    <a href="{{ route('ubicaciones.create') }}" class="btn btn-primary">Nueva ubicación</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Área</th>
                <th>Capacidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ubicaciones as $ubicacion)
                <tr>
                    <td>{{ $ubicacion->id_ubicacion }}</td>
                    <td>{{ $ubicacion->nombre_area }}</td>
                    <td>{{ $ubicacion->capacidad }}</td>
                    <td>
                        <a href="{{ route('ubicaciones.show', $ubicacion) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                        <a href="{{ route('ubicaciones.edit', $ubicacion) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('ubicaciones.destroy', $ubicacion) }}" method="POST" class="d-inline-block" onsubmit="return confirm('¿Eliminar esta ubicación?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No hay ubicaciones registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $ubicaciones->links() }}
@endsection
