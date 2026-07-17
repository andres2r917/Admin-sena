<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApprenticeController;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TrainingCenterController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\TeacherController;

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


// RUTAS DE ÁREAS
Route::get('areas/create', [AreaController::class, 'create'])->name('areas.create');
Route::post('areas/store', [AreaController::class, 'salida'])->name('areas.store');
Route::get('areas/list', [AreaController::class, 'index'])->name('areas.index');
Route::get('show/{id}', [AreaController::class, 'show'])->name('areas.show');
//CRUDS
Route::get('areas/{id}/edit', [AreaController::class, 'edit'])->name('areas.edit');
Route::put('areas/{id}', [AreaController::class, 'update'])->name('areas.update');
Route::delete('areas/{id}', [AreaController::class, 'destroy'])->name('areas.destroy');

// RUTAS DE CENTROS DE FORMACIÓN
Route::get('trainingcenter/registrar', [TrainingCenterController::class, 'registro'])->name('trainingcenters.registrar');
Route::post('trainingcenter/dato', [TrainingCenterController::class, 'datos'])->name('trainingcenters.datos'); // <-- Cambiado 'dato' por 'datos'
Route::get('trainingcenter/list', [TrainingCenterController::class, 'index'])->name('trainingcenters.index');

// RUTAS DE COMPUTADORES
Route::get('computer/computador', [ComputerController::class, 'marca'])->name('computer.computador');
Route::post('computer/model', [ComputerController::class, 'model'])->name('computer.model');
Route::get('computer/list', [ComputerController::class, 'index'])->name('computer.index'); // <-- AGREGADA

// RUTAS DE INSTRUCTORES (TEACHER)
Route::get('teacher/registro', [TeacherController::class, 'registro'])->name('teacher.registro');
Route::post('teacher/admin', [TeacherController::class, 'dato'])->name('teacher.admin');
Route::get('teacher', [TeacherController::class, 'index'])->name('teacher.index');
//  CRUDS
Route::get('profesores/{id}/edit', [TeacherController::class, 'edit'])->name('teacher.edit');
Route::put('profesores/{id}', [TeacherController::class, 'update'])->name('teacher.update');
Route::delete('profesores/{id}', [TeacherController::class, 'destroy'])->name('teacher.destroy');

// RUTAS DE CURSOS (COURSE)
Route::get('course/registro', [CourseController::class, 'registro'])->name('course.registro');
Route::post('course/admin', [CourseController::class, 'dato'])->name('course.admin');
Route::get('course/list', [CourseController::class, 'index'])->name('course.index'); // <-- AGREGADA

// RUTAS DE APRENDICES
Route::get('aprendice/registro', [ApprenticeController::class, 'registro'])->name('Aprendice.registro');
Route::post('aprendice/admin', [ApprenticeController::class, 'dato'])->name('Aprendice.admin');
Route::get('aprendice/list', [ApprenticeController::class, 'index'])->name('Aprendice.index');
//CRUDS
Route::get('aprendices/{id}/edit', [ApprenticeController::class, 'edit'])->name('Aprendice.edit');
Route::put('aprendices/{id}', [ApprenticeController::class, 'update'])->name('Aprendice.update');
Route::delete('aprendices/{id}', [ApprenticeController::class, 'destroy'])->name('Aprendice.destroy');