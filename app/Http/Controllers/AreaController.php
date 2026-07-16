<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;

class AreaController extends Controller
{
    // Muestra el listado de áreas (tu vista index con la tabla)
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
        // Validamos que el nombre sea obligatorio y único en la tabla "areas"
        $request->validate([
            'name' => 'required|string|max:255|unique:areas,name',
        ]);

        Area::create($request->all());

        // Redirecciona al listado de áreas con un mensaje de éxito
        return redirect()->route('areas.index')->with('success', 'Área creada con éxito.');
    }
}