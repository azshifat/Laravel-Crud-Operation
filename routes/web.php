<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\StudentController; 

// Route::get('/', [StudentController::class, 'student'])->name('student');
// Route::post('/addstudent', [StudentController::class,'addstudent'])->name('addstudent');







Route::get('/student/show', [StudentController::class,'ShowStudent'])->name('show.student');


Route::get('/student/search', [StudentController::class,'SearchStudent'])->name('search.student');

Route::get('/about', [StudentController::class,'about'])->name('about');