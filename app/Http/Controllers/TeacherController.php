<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Area;
use App\Models\TrainingCenter;
class TeacherController extends Controller
{

    public function registro(){

     $areas=Area::all();
     $training_centers=TrainingCenter::all();
        return view('teacher.register',compact('areas','training_centers'));
     

    }
    
    public function dato(Request $request){
        Teacher::create($request->all());
    }
}
