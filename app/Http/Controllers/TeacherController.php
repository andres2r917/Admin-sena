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
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'area_id' => 'nullable|exists:areas,id',
            'training_center_id' => 'nullable|exists:training_centers,id',
        ]);

        Teacher::create($request->all());

        return redirect()->route('teacher.index')->with('success', 'Profesor registrado con éxito.');
    }

    // Muestra el formulario para editar un profesor existente
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        $areas = Area::all();
        $training_centers = TrainingCenter::all();

        // Asegúrate de que tu vista de edición esté guardada como 'resources/views/teacher/edit.blade.php'
        return view('teacher.edit', compact('teacher', 'areas', 'training_centers'));
    }

    // Guarda los cambios del profesor en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // Validamos el email único ignorando el ID del profesor que estamos editando
            'email' => 'required|email|max:255|unique:teachers,email,' . $id,
            'area_id' => 'nullable|exists:areas,id',
            'training_center_id' => 'nullable|exists:training_centers,id',
        ]);

        $teacher = Teacher::findOrFail($id);
        $teacher->update($request->all());

        return redirect()->route('teacher.index')->with('success', 'Profesor actualizado con éxito.');
    }

    // Elimina el profesor de la base de datos
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return redirect()->route('teacher.index')->with('success', 'Profesor eliminado correctamente.');
    }
}