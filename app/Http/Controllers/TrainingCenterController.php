<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainingCenter;

class TrainingCenterController extends Controller
{
    // Muestra la lista de centros
    public function index()
    {
        $training_centers = TrainingCenter::all();
        return view('trainingcenter.index', compact('training_centers'));
    }

    // Muestra el formulario de registro del centro
    public function registro()
    {
        return view('trainingcenter.registro');
    }

    // NUEVO MÉTODO: Guarda el centro de formación en la base de datos
   // Guarda el centro de formación en la base de datos
    public function datos(Request $request)
    {
        // 1. Validamos los campos que vienen del formulario
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        // 2. Creamos el registro en la tabla 'training_centers'
        TrainingCenter::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        // 3. Redireccionamos a la lista de centros
        return redirect()->route('trainingcenters.index')->with('success', 'Centro de formación creado con éxito.');
    }
}