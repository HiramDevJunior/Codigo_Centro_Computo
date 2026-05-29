@extends('layouts.app')

@section('title', 'Equipos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Equipos</h1>
    <a href="{{ route('equipos.create') }}" class="btn btn-primary">Nuevo equipo</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Tipo</th>
                <th>Serie</th>
                <th>Marca</th>
                <th>Ubicación</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->id_equipo }}</td>
                    <td>{{ $equipo->tipo_equipo }}</td>
                    <td>{{ $equipo->num_serie }}</td>
                    <td>{{ $equipo->marca }}</td>
                    <td>{{ $equipo->ubicacion->nombre_area ?? 'Sin ubicación' }}</td>
                    <td>{{ $equipo->estado }}</td>
                    <td>
                        <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                        <a href="{{ route('equipos.edit', $equipo) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('equipos.destroy', $equipo) }}" method="POST" class="d-inline-block" onsubmit="return confirm('¿Eliminar este equipo?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay equipos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $equipos->links() }}
@endsection
