<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Area;
use App\Models\TrainingCenter; 

class CourseController extends Controller
{
    /**
     * Muestra la lista de cursos.
     */
    public function index()
    {
        $courses = Course::all();

        return view('course.index', compact('courses'));
    }

    /**
     * Muestra el formulario de registro.
     */
 public function registro()
{
    $areas = Area::all();
    $trainingcenters = TrainingCenter::all(); 
    
    // CAMBIO: De 'course.registro' a 'course.registros'
    return view('course.registros', compact('areas', 'trainingcenters'));
}
    
    /**
     * Almacena un nuevo curso en la base de datos.
     */
    public function dato(Request $request)
    {
        // Validamos que los campos requeridos lleguen desde el formulario
        $request->validate([
            'name' => 'required|string|max:255', 
            'area_id' => 'required',
            'training_center_id' => 'required',
        ]);

        // Guarda el curso usando asignación masiva
        Course::create($request->all());

        // Redirecciona al index de cursos
        return redirect()->route('course.index')->with('success', 'Curso creado con éxito.');
    }
}