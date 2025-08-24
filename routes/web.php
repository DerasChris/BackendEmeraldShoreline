<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\HomepageController;
Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage.index');
    Route::get('/homepage/{id}', [HomepageController::class, 'show'])->name('homepage.show');
    Route::post('/homepage', [HomepageController::class, 'store'])->name('homepage.store');
    Route::post('/homepage/{id}', [HomepageController::class, 'update'])->name('homepage.update'); // o PUT
    Route::delete('/homepage/{id}', [HomepageController::class, 'destroy'])->name('homepage.destroy');
});

Route::get('/api/contenido', [ApiController::class, 'contenido'])
    ->middleware(['auth'])
    ->name('api.contenido');

require __DIR__.'/auth.php';
