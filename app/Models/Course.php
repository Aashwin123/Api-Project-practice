<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['title', 'teacher_id'];
    public function teachers()
{
    return $this->belongsToMany(Teacher::class);
}
}
