<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/students', [StudentController::class, 'index'])->name('students.index');
// Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
// Route::post('/students', [StudentController::class, 'store'])->name('students.store');
// Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
// // Ikasle bat aldatzeko
// Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
// Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
// // Ikasle bat ezabatzeko
Route::get('/students/{student}/delete', [StudentController::class, 'delete'])->name('students.delete');
// Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

Route::resource('students', StudentController::class);


Route::get('/teachers', [TeacherController::class, 'index'])->name('homeTeacher');
Route::get('/teachers/{teacher}/delete', [TeacherController::class, 'delete'])->name('teachers.delete');
Route::resource('teachers', TeacherController::class);

Route::get('/modules', [ModuleController::class, 'index'])->name('homeModule');
Route::get('/modules/{module}/delete', [ModuleController::class, 'delete'])->name('modules.delete');
Route::resource('modules', ModuleController::class);

Route::get('/students/{student}/enrollments/edit', [EnrollmentController::class, 'edit'])
    ->name('students.enrollments.edit');

Route::put('/students/{student}/enrollments', [EnrollmentController::class, 'update'])
    ->name('students.enrollments.update');

Route::get('/students/{student}/enrollments/notes', [EnrollmentController::class, 'showNotes'])
    ->name('students.enrollments.notes');

Route::put('/students/{student}/enrollments/notes', [EnrollmentController::class, 'updateNotes'])
    ->name('students.enrollments.notes.update');