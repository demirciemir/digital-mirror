<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/vaka-analizi', function () {
    return view('vaka-analizi');
})->name('vaka.analizi');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Consent Simulation Endpoint
Route::post('/api/consent', [\App\Http\Controllers\ConsentController::class, 'store'])->name('api.consent');

// 🪞 Digital Mirror Public Routes
Route::prefix('ayna')->name('mirror.')->group(function () {
    Route::get('/', [\App\Http\Controllers\PlatformController::class, 'index'])->name('index');
    Route::get('/platform/{platform:slug}', [\App\Http\Controllers\PlatformController::class, 'show'])->name('show');
});

Route::get('/kiyasla', [\App\Http\Controllers\PlatformController::class, 'compare'])->name('versus');
Route::get('/cerez-simulasyonu-sonuc', [\App\Http\Controllers\PersonaController::class, 'show'])->name('persona.show');

Route::get('/kontrol-paneli', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
