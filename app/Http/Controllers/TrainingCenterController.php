<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainingCenter;

class TrainingCenterController extends Controller
{
    public function index()
    {
        $training_centers = TrainingCenter::all();

        // CORRECCIÓN: De 'trainingcenters.index' a 'trainingcenter.index'
        return view('trainingcenter.index', compact('training_centers'));
    }

    public function registro()
    {
        // CORRECCIÓN (Línea 21): De 'trainingcenters.registrar' a 'trainingcenter.registro'
        return view('trainingcenter.registro');
    }

    public function dato(Request $request)
    {
        // Es buena práctica validar antes de guardar
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        TrainingCenter::create($request->all());

        // Redirecciona para evitar que la pantalla quede en blanco
        return redirect()->route('training_center.index')->with('success', 'Centro creado con éxito');
    }
}