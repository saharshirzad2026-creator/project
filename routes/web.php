<?php

use App\Http\Controllers\ClassesController;
use App\Http\Controllers\TeachersController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('users', [UserController::class, 'index']);
Route::get('students', [StudentsController::class, 'index']);
Route::get('teachers', [TeachersController::class, 'index']);
Route::get('classes', [ClassesController::class, 'index']);
Route::get('addTeacher', [TeachersController::class, 'showAddForm']);
Route::post('createTeacher', [TeachersController::class, 'create']);
