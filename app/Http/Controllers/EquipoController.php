<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('ubicacion')->orderBy('tipo_equipo')->paginate(10);

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $ubicaciones = Ubicacion::orderBy('nombre_area')->get();

        return view('equipos.create', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_equipo' => 'required|string|max:255',
            'num_serie' => 'required|string|max:255|unique:equipos,num_serie',
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'caracteristicas' => 'nullable|string',
            'estado' => 'required|string|max:255',
            'ubicacion_id' => 'required|exists:ubicaciones,id_ubicacion',
        ]);

        Equipo::create($validated);

        return redirect()->route('equipos.index')->with('success', 'Equipo creado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        $equipo->load('ubicacion', 'mantenimientos');

        return view('equipos.show', compact('equipo'));
    }

    public function edit(Equipo $equipo)
    {
        $ubicaciones = Ubicacion::orderBy('nombre_area')->get();

        return view('equipos.edit', compact('equipo', 'ubicaciones'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $validated = $request->validate([
            'tipo_equipo' => 'required|string|max:255',
            'num_serie' => 'required|string|max:255|unique:equipos,num_serie,' . $equipo->id_equipo . ',id_equipo',
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'caracteristicas' => 'nullable|string',
            'estado' => 'required|string|max:255',
            'ubicacion_id' => 'required|exists:ubicaciones,id_ubicacion',
        ]);

        $equipo->update($validated);

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado correctamente.');
    }
}
