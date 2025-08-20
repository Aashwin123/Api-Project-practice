<?php

use App\Http\Controllers\CourseTeacherController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});
 Route::get('/user',[StudentController::class,'user_detail']);
 Route::get('create',[StudentController::class,'create']);
 Route::get('read',[StudentController::class,'read']);
 Route::get('update',[StudentController::class,'update']);
 Route::get('delete',[StudentController::class,'delete']);



 //this route is for practicing query builder



Route::get('/insert-teachers', [CourseTeacherController::class, 'create_teacher']);
Route::get('/insert-courses', [CourseTeacherController::class, 'create_course']);
