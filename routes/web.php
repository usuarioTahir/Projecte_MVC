<?php

use App\Http\Controllers\JugadorController;
use App\Http\Controllers\EquipController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('jugadors.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('jugadors.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('jugadors', JugadorController::class);
    Route::resource('equips', EquipController::class);
});

require __DIR__.'/auth.php';