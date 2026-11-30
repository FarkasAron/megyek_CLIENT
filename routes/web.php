<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountyController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cities');

// Bejelentkezés
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Adatmódosítás: csak bejelentkezve (az api_token a sessionben van).
// A create útvonalaknak a {id}-s útvonalak előtt kell lenniük.
Route::middleware('api.token')->group(function () {
    Route::get('/counties/create', [CountyController::class, 'create'])->name('counties.create');
    Route::post('/counties', [CountyController::class, 'store'])->name('counties.store');
    Route::get('/counties/{id}/edit', [CountyController::class, 'edit'])->name('counties.edit');
    Route::put('/counties/{id}', [CountyController::class, 'update'])->name('counties.update');
    Route::delete('/counties/{id}', [CountyController::class, 'destroy'])->name('counties.destroy');

    Route::get('/cities/create', [CityController::class, 'create'])->name('cities.create');
    Route::post('/cities', [CityController::class, 'store'])->name('cities.store');
    Route::get('/cities/{id}/edit', [CityController::class, 'edit'])->name('cities.edit');
    Route::put('/cities/{id}', [CityController::class, 'update'])->name('cities.update');
    Route::delete('/cities/{id}', [CityController::class, 'destroy'])->name('cities.destroy');
});

// Megyék
Route::get('/counties', [CountyController::class, 'index'])->name('counties.index');
Route::get('/counties/{id}', [CountyController::class, 'show'])->name('counties.show');

// Városok
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/cities/{id}', [CityController::class, 'show'])->name('cities.show');
