<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\TaskrecordingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskrecordingController::class, 'index'])->name('home');

Route::get('/taskrecording', [TaskrecordingController::class, 'index'])->name('taskrecording.index');
Route::get('/taskrecording/create', [TaskrecordingController::class, 'create'])->name('taskrecording.create');
Route::post('/taskrecording/store', [TaskrecordingController::class, 'store'])->name('taskrecording.store');
Route::get('/taskrecording/{taskrecording}/edit', [TaskrecordingController::class, 'edit'])->name('taskrecording.edit');
Route::put('/taskrecording/{taskrecording}', [TaskrecordingController::class, 'update'])->name('taskrecording.update');
Route::delete('/taskrecording/{taskrecording}', [TaskrecordingController::class, 'destroy'])->name('taskrecording.destroy');

Route::get('/lecturers', [LecturerController::class, 'index'])->name('lecturers.index');
Route::get('/lecturers/create', [LecturerController::class, 'create'])->name('lecturers.create');
Route::post('/lecturers', [LecturerController::class, 'store'])->name('lecturers.store');
Route::get('/lecturers/{lecturer}', [LecturerController::class, 'show'])->name('lecturers.show');
Route::get('/lecturers/{lecturer}/edit', [LecturerController::class, 'edit'])->name('lecturers.edit');
Route::put('/lecturers/{lecturer}', [LecturerController::class, 'update'])->name('lecturers.update');
Route::delete('/lecturers/{lecturer}', [LecturerController::class, 'destroy'])->name('lecturers.destroy');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');