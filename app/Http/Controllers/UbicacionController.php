<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Http\Request;

class UbicacionController extends Controller
{
    public function index()
    {
        $ubicaciones = Ubicacion::orderBy('nombre_area')->paginate(10);

        return view('ubicaciones.index', compact('ubicaciones'));
    }

    public function create()
    {
        return view('ubicaciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_area' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
        ]);

        Ubicacion::create($validated);

        return redirect()->route('ubicaciones.index')->with('success', 'Ubicación creada correctamente.');
    }

    public function show(Ubicacion $ubicacione)
    {
        return view('ubicaciones.show', ['ubicacion' => $ubicacione]);
    }

    public function edit(Ubicacion $ubicacione)
    {
        return view('ubicaciones.edit', ['ubicacion' => $ubicacione]);
    }

    public function update(Request $request, Ubicacion $ubicacione)
    {
        $validated = $request->validate([
            'nombre_area' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
        ]);

        $ubicacione->update($validated);

        return redirect()->route('ubicaciones.index')->with('success', 'Ubicación actualizada correctamente.');
    }

    public function destroy(Ubicacion $ubicacione)
    {
        $ubicacione->delete();

        return redirect()->route('ubicaciones.index')->with('success', 'Ubicación eliminada correctamente.');
    }
}
