<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/course/create', [App\Http\Controllers\CourseController::class, 'create'])->name('course.create');
Route::post('/course', [App\Http\Controllers\CourseController::class, 'store'])->name('course.store');
// Route::post('/course_get', [App\Http\Controllers\CourseController::class, 'course_get'])->name('course_get');
Route::post('/cour_cm', [App\Http\Controllers\CourseController::class, 'cour_cm'])->name('cour_cm');
Route::post('/module_post', [App\Http\Controllers\CourseController::class, 'module_post'])->name('module_post');
Route::post('/content_post', [App\Http\Controllers\CourseController::class, 'content_post'])->name('content_post');
