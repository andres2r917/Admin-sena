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
        return view('aprendice.index', compact('apprentices'));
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
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:apprentices,email',
        'cell_number' => 'required|string|max:20',
        'course_id' => 'required|exists:courses,id',
        'computer_id' => 'required|exists:computers,id',
    ]);

    Apprentice::create($request->all());

    return redirect()->route('Aprendice.index')->with('success', 'Aprendiz registrado exitosamente.');
}
}