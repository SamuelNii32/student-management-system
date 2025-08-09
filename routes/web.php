<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; 
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('students', StudentController::class);

Route::get('students/{student}/destroy', [StudentController::class, 'destroy'])->name('students.destroy');
// Soft delete related routes
Route::delete('courses/trash/{id}', [CourseController::class, 'trash'])->name('courses.trash');
Route::get('courses/trashed', [CourseController::class, 'trashed'])->name('courses.trashed');
Route::get('courses/restore/{id}', [CourseController::class, 'restore'])->name('courses.restore');

// Resource route for all CRUD
Route::resource('courses', CourseController::class);