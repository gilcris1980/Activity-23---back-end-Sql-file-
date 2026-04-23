<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SnackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route - ginagamit ang SnackController para sa inventory list
Route::get('/dashboard', [SnackController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route para sa pag-save (Create) ng bagong snack
Route::post('/snacks', [SnackController::class, 'store'])
    ->middleware(['auth'])
    ->name('snacks.store');

// Route para sa pag-delete (Destroy) ng snack
Route::delete('/snacks/{id}', [SnackController::class, 'destroy'])
    ->middleware(['auth'])
    ->name('snacks.destroy');

// Routes para sa User Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';