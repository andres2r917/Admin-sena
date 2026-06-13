<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training_center extends Model
{
    use HasFactory;

      protected $fillable = ['name', 'location'];

      public function teachers(){
        return $this->HasMany('App\Models\teacher');
    }
      public function Courses(){
        return $this->hasMany('App\Models\Course');
    }
}
