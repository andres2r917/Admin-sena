<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

      public function Area(){
        return $this->hasMany('App\Models\Areas');
    }
      public function Training_center(){
        return $this->belongsTo('App\Models\Training_center');
    }
      public function Apprentices(){
        return $this->hasMany('App\Models\Apprentice');
    }
      public function Teacher(){
        return $this->belongsTo('App\Models\Teacher');
    }
}
