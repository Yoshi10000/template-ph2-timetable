<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TimetableEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/timetable', [TimetableController::class, 'index']);

Route::view('/register', 'auth.form', ['register' => true])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::view('/login', 'auth.form', ['register' => false])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/entries', [TimetableEntryController::class, 'index'])->name('entries.index');
    Route::get('/entries/create', [TimetableEntryController::class, 'create'])->name('entries.create');
    Route::post('/entries', [TimetableEntryController::class, 'store'])->name('entries.store');
    Route::delete('/entries/{entry}', [TimetableEntryController::class, 'destroy'])->name('entries.destroy');
});
