<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\TrainingCenterController;
use App\Http\Controllers\ComputerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('areas/create',[AreaController::class,'create'])->name('area.create');
Route::post('areas/salida',[AreaController::class,'salida'])->name('area.store');

Route::get('trainingcenter/registro',[TrainingCenterController::class,'operador'])->name('trainingcenter.registro');
Route::post('trainingcenter/salidas',[TrainingCenterController::class,'recurso'])->name('trainingcenter.salidas');

Route::get('computer/computador',[ComputerController::class,'operacion'])->name('computer.computador');
Route::post('computer/completado',[ComputerController::class,'salir'])->name('computer.completado');