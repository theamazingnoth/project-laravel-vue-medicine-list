<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::get('/api/meds', [App\Http\Controllers\MedsController::class, 'index'])->name('meds');
Route::post('/api/meds', [App\Http\Controllers\MedsController::class, 'store'])->name('meds.store');
Route::get('/api/meds/{id}', [App\Http\Controllers\MedsController::class, 'show'])->name('meds.show');
Route::put('/api/meds/{id}', [App\Http\Controllers\MedsController::class, 'update'])->name('meds.update');
Route::delete('/api/meds/{id}', [App\Http\Controllers\MedsController::class, 'destroy'])->name('meds.destroy');


// Create a route for the index of meds
Route::inertia('/meds', 'Meds/Index')->name('meds.index');
Route::inertia('/meds/create', 'Meds/Create')->name('meds.create');
Route::inertia('/meds/{id}', 'Meds/Show')->name('meds.show');
Route::inertia('/meds/edit/{id}', 'Meds/Edit')->name('meds.edit');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
