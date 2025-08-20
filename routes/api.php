<?php

use App\Http\Controllers\CourseTeacherController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::get('test',function()
// {
//     return ['name'=>'Aashwin','id'=>'2078 batch'];
// });
// Route::get('/user_detail',[StudentController::class,'user_detail'])->name('user_detail');

// Route::post('/add',[studentcontroller::class,'addstudent'])->name('add');

// Route::put('/update-student',[studentcontroller::class,'updatestudent'])->name('update-student');
Route::get('/students',[StudentController::class,'all_student']);
Route::get('/students/{id}',[StudentController::class,'show']);

Route::post('/students',[StudentController::class,'store']);
Route::put('/students/{id}',[StudentController::class,'update']);
Route::delete('/students/{id}',[StudentController::class,'destroy']);

//for query builder
Route::get('/teachers',[CourseTeacherController::class,'fetch_teachers']);
Route::get('/courses',[CourseTeacherController::class,'fetch_courses']);
Route::get('/coursesWithTeachers',[CourseTeacherController::class,'courses_with_teachers']);
Route::get('/teacher-courses/{id}',[CourseTeacherController::class,'getSubjects']);
Route::get('/one-to-one/{id}',[CourseTeacherController::class,'get_primary_course']);
Route:: get('/teachers/{teacherId}/assign-course/{courseId}',[CourseTeacherController::class,'assignCourseToTeacher']);
Route::get('/teachers/{teacherId}/courses',[CourseTeacherController::class,'getCoursesOfTeacher']);