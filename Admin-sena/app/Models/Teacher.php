<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

     public function Area(){
        return $this->belongsTo('App\Models\Areas');
    }
  public function Training_center(){
        return $this->belongsTo('App\Models\Training_center');
    }
        public function Course(){
            return $this->belongsTo('App\Models\Course');
        }

}
