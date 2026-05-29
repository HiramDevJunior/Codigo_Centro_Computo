@extends('layouts.app')

@section('title', 'Mantenimientos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Mantenimientos</h1>
    <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary">Nuevo mantenimiento</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Equipo</th>
                <th>Tipo</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mantenimientos as $mantenimiento)
                <tr>
                    <td>{{ $mantenimiento->id_mantenimiento }}</td>
                    <td>{{ $mantenimiento->equipo->tipo_equipo ?? 'Equipo eliminado' }} - {{ $mantenimiento->equipo->num_serie ?? '' }}</td>
                    <td>{{ $mantenimiento->tipo_mantenimiento }}</td>
                    <td>{{ $mantenimiento->fecha_mantenimiento }}</td>
                    <td>
                        <a href="{{ route('mantenimientos.show', $mantenimiento) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                        <a href="{{ route('mantenimientos.edit', $mantenimiento) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('mantenimientos.destroy', $mantenimiento) }}" method="POST" class="d-inline-block" onsubmit="return confirm('¿Eliminar este mantenimiento?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No hay registros de mantenimiento.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $mantenimientos->links() }}
@endsection
