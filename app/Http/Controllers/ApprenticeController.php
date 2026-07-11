<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apprentice;
use App\Models\Course;
use App\Models\Computer;

class ApprenticeController extends Controller
{
    public function index()
    {
        $apprentices = Apprentice::all();

        // CORRECCIÓN: De 'Aprendice.index' a 'aprendiz.index'
        return view('aprendiz.index', compact('apprentices'));
    }

  public function registro()
{
    $courses = Course::all();
    $computers = Computer::all();

    // Cambiado a 'aprendice.registro' 
    return view('aprendice.registro', compact('courses', 'computers'));
}
  

    public function dato(Request $request)
    {
        // Guardamos el registro
        Apprentice::create($request->all());

        // Redireccionamos para que no se quede la pantalla en blanco
        return redirect()->route('apprentice.index')->with('success', 'Aprendiz creado con éxito');
    }
}