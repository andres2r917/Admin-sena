<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function trainingcenter()
    {
        return $this->belongsTo(Training_Center::class);
    }

    public function apprentices()
    {
        return $this->hasMany(Apprentice::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class);
    }
    protected $fillable = [
    'course_number',
    'name',
    'day',
    'area_id',
    'trainingcenter_id',
];
}
