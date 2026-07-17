<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apprentice;
use App\Models\Course;
use App\Models\Computer;

class ApprenticeController extends Controller
{
    // Muestra el listado de aprendices
    public function index()
    {
        $apprentices = Apprentice::all();
        return view('aprendice.index', compact('apprentices'));
    }

    // Muestra el formulario de registro
    public function registro()
    {
        $courses = Course::all();
        $computers = Computer::all();
        return view('aprendice.registro', compact('courses', 'computers'));
    }

    // Guarda el aprendiz en la base de datos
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

    // Muestra el formulario para editar un aprendiz existente
    public function edit($id)
    {
        $apprentice = Apprentice::findOrFail($id);
        $courses = Course::all();
        $computers = Computer::all();

        // Carga la vista 'edit.blade.php' dentro de tu carpeta 'aprendice'
        return view('aprendice.edit', compact('apprentice', 'courses', 'computers'));
    }

    // Guarda los cambios del aprendiz en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:apprentices,email,' . $id,
            'cell_number' => 'required|string|max:20',
            'course_id' => 'required|exists:courses,id',
            'computer_id' => 'required|exists:computers,id',
        ]);

        $apprentice = Apprentice::findOrFail($id);
        $apprentice->update($request->all());

        return redirect()->route('Aprendice.index')->with('success', 'Aprendiz actualizado exitosamente.');
    }

    // Elimina el aprendiz de la base de datos
    public function destroy($id)
    {
        $apprentice = Apprentice::findOrFail($id);
        $apprentice->delete();

        return redirect()->route('Aprendice.index')->with('success', 'Aprendiz eliminado correctamente.');
    }
}