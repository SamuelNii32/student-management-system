<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; 
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfessorController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('students', StudentController::class);
Route::resource('professors', ProfessorController::class);
Route::resource('courses', CourseController::class);

// Soft delete related routes for students
Route::delete('students/trash/{id}', [StudentController::class, 'trash'])->name('students.trash');
Route::get('students/trashed', [StudentController::class, 'trashed'])->name('students.trashed');
Route::get('students/restore/{id}', [StudentController::class, 'restore'])->name('students.restore');

// Soft delete related routes for courses
Route::delete('courses/trash/{id}', [CourseController::class, 'trash'])->name('courses.trash');
Route::get('courses/trashed', [CourseController::class, 'trashed'])->name('courses.trashed');
Route::get('courses/restore/{id}', [CourseController::class, 'restore'])->name('courses.restore');

// Soft delete related routes for professors
Route::delete('professors/trash/{id}', [ProfessorController::class, 'trash'])->name('professors.trash');
Route::get('professors/trashed', [ProfessorController::class, 'trashed'])->name('professors.trashed');
Route::get('professors/restore/{id}', [ProfessorController::class, 'restore'])->name('professors.restore');