<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Computer;

class ComputerController extends Controller
{
    /**
     * Muestra la vista del computador (marca).
     */
    public function marca()
    {
        return view('computer.computador');
    }

    /**
     * Muestra la vista del computador (operacion).
     */
    public function operacion()
    {
        return view('computer.computador');
    }

    /**
     * Método de prueba/salida de datos.
     */
    public function salir(Request $comillas)
    {
        $manejo = new Computer();
        $manejo->numero = $comillas->numero;
        $manejo->marca = $comillas->marca;
        return $manejo;
    }

    /**
     * Almacena el computador en la base de datos de forma segura.
     */
    public function model(Request $request)
    {
        // 1. Validamos que los campos del formulario no lleguen vacíos
        $request->validate([
            'numero' => 'required',
            'marca'  => 'required',
        ]);

        // 2. Mapeamos los datos de español a inglés para que coincidan con la Base de Datos
        Computer::create([
            'number' => $request->numero, // Guarda el input 'numero' en la columna 'number'
            'brand'  => $request->marca,  // Guarda el input 'marca' en la columna 'brand'
        ]);

        // 3. Redirecciona a la página anterior con un mensaje de éxito
        return redirect()->back()->with('success', 'Computador registrado exitosamente.');
    }
}