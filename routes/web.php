<?php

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
