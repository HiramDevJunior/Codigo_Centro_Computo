<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Mantenimiento;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    public function index()
    {
        $mantenimientos = Mantenimiento::with('equipo')->orderByDesc('fecha_mantenimiento')->paginate(10);

        return view('mantenimientos.index', compact('mantenimientos'));
    }

    public function create()
    {
        $equipos = Equipo::orderBy('tipo_equipo')->get();

        return view('mantenimientos.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_equipo' => 'required|exists:equipos,id_equipo',
            'tipo_mantenimiento' => 'required|string|max:255',
            'descripcion_falla' => 'nullable|string',
            'acciones_realizadas' => 'nullable|string',
            'fecha_mantenimiento' => 'required|date',
        ]);

        Mantenimiento::create($validated);

        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento registrado correctamente.');
    }

    public function show(Mantenimiento $mantenimiento)
    {
        $mantenimiento->load('equipo');

        return view('mantenimientos.show', compact('mantenimiento'));
    }

    public function edit(Mantenimiento $mantenimiento)
    {
        $equipos = Equipo::orderBy('tipo_equipo')->get();

        return view('mantenimientos.edit', compact('mantenimiento', 'equipos'));
    }

    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        $validated = $request->validate([
            'id_equipo' => 'required|exists:equipos,id_equipo',
            'tipo_mantenimiento' => 'required|string|max:255',
            'descripcion_falla' => 'nullable|string',
            'acciones_realizadas' => 'nullable|string',
            'fecha_mantenimiento' => 'required|date',
        ]);

        $mantenimiento->update($validated);

        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento actualizado correctamente.');
    }

    public function destroy(Mantenimiento $mantenimiento)
    {
        $mantenimiento->delete();

        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento eliminado correctamente.');
    }
}
