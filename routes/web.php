<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProgrammeController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/courses', [CourseController::class, 'index'])->name('courses');
Route::get('/courses/digital-science', [CourseController::class, 'digitalScience'])->name('courses.digital-science');

Route::get('/programmes', [ProgrammeController::class, 'index'])->middleware(['auth', 'verified'])->name('programmes.index');
Route::get('/programmes/{programme}', [ProgrammeController::class, 'show'])->middleware(['auth', 'verified'])->name('programmes.show');

use App\Http\Controllers\ApplicationController;

Route::middleware(['auth'])->group(function () {
    Route::get('/application', [ApplicationController::class, 'newForm'])->name('application.form');
    Route::get('/application/form/{id}', [ApplicationController::class, 'showForm'])->name('application.prevform');
    Route::post('/application/save/{id}', [ApplicationController::class, 'saveProgress'])->name('application.save');
    Route::post('/application/submit', [ApplicationController::class, 'submit'])->name('application.submit');
    Route::delete('/application/delete/{id}', [ApplicationController::class, 'deleteApplication'])->name('application.delete');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/my-applications', [ApplicationController::class, 'myApplications'])->name('application.my');
    // View a specific application
    Route::get('/application/{id}', [ApplicationController::class, 'viewApplication'])->name('application.view');
});



require __DIR__.'/auth.php';
