<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;
class AreaController extends Controller
{
  

 public function index(){

        $areas=Area::all();

        return view('areas.index',compact('areas'));


    }
    //
    public function create(){
        return view('areas.create');
    }
    public function salida(Request $request){

        Area::create($request->all());

    }
}