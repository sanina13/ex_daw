<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\CourseController;


#routes
Route::resource('programs', ProgramController::class);

Route::resource('students', StudentController::class);

Route::resource('grades', GradeController::class);

Route::resource('courses', CourseController::class);

Route::view('/teste', 'teste');
