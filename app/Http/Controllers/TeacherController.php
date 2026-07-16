<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Area;
use App\Models\TrainingCenter;

class TeacherController extends Controller
{
    // Muestra la tabla con todos los profesores y sus relaciones
    public function index()
    {
        $teachers = Teacher::with(['area', 'trainingCenter'])->get();
        return view('teacher.index', compact('teachers'));
    }

    // Muestra el formulario de registro
    public function registro()
    {
        $areas = Area::all();
        $training_centers = TrainingCenter::all();
        return view('teacher.register', compact('areas', 'training_centers'));
    }
    
    // Guarda los datos del profesor y redirecciona a la tabla
    public function dato(Request $request)
    {
        // Es buena práctica validar los datos antes de guardarlos
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'area_id' => 'nullable|exists:areas,id',
            'training_center_id' => 'nullable|exists:training_centers,id',
        ]);

        Teacher::create($request->all());

        // Redirecciona a la tabla de profesores con un mensaje de éxito
        return redirect()->route('teacher.index')->with('success', 'Profesor registrado con éxito.');
    }
}