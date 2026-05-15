<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\CertificationController;

// Rutas públicas del portfolio
Route::get('/', [App\Http\Controllers\PortfolioController::class, 'index'])->name('home');
// Ruta pública del CV
Route::get('/cv/download', [ProfileController::class, 'downloadCV'])->name('cv.download');
// Ruta pública de contacto
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// Rutas del panel admin (protegidas por autenticación)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.profile.edit', 1);
    });
    Route::resource('profile', ProfileController::class)->only(['edit', 'update']);
    Route::resource('experiences', ExperienceController::class);
    Route::resource('educations', EducationController::class);
    Route::resource('skills', SkillController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('certifications', CertificationController::class);
    Route::get('cv/download', [ProfileController::class, 'downloadCV'])->name('admin.cv.download');
    Route::resource('contacts', \App\Http\Controllers\Admin\ContactController::class)
     ->only(['index', 'show', 'destroy']);
});

require __DIR__.'/auth.php';