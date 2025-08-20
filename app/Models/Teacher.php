<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name',
        'email',
        
    ];
    
//     public function primarycourse()
//    {return $this->hasOne(Course::class, 'teacher_id', 'id');}
//     public function primarycourse()
//    {return $this->hasMany(Course::class, 'teacher_id', 'id');} 
public function courses()
{
    return $this->belongsToMany(Course::class);
}
public function getCoursesOfTeacher($teacherId)
{
    $teacher = Teacher::with('courses')->findOrFail($teacherId);

    return response()->json([
        'teacher' => $teacher->name,
        'courses' => $teacher->courses
    ]);
}

}
