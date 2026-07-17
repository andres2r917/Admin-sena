<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;

class AreaController extends Controller
{
    // Muestra el listado de áreas
    public function index()
    {
        $areas = Area::all();
        return view('areas.index', compact('areas'));
    }

    // Muestra el formulario para crear una nueva área
    public function create()
    {
        return view('areas.create');
    }

    // Guarda el área en la base de datos y redirecciona
    public function salida(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:areas,name',
        ]);

        Area::create($request->all());

        return redirect()->route('areas.index')->with('success', 'Área creada con éxito.');
    }

    // Muestra el formulario para editar un área existente
    public function edit($id)
    {
        $area = Area::findOrFail($id);
        return view('areas.edit', compact('area'));
    }

    // Guarda los cambios del área en la base de datos
    public function update(Request $request, $id)
    {
        // Validamos que el nombre sea obligatorio, único (ignorando el ID actual para que deje guardar si no cambia el nombre)
        $request->validate([
            'name' => 'required|string|max:255|unique:areas,name,' . $id,
        ]);

        $area = Area::findOrFail($id);
        $area->update($request->all());

        return redirect()->route('areas.index')->with('success', 'Área actualizada con éxito.');
    }

    // Elimina el área de la base de datos
    public function destroy($id)
    {
        $area = Area::findOrFail($id);
        $area->delete();

        return redirect()->route('areas.index')->with('success', 'Área eliminada con éxito.');
    }
}