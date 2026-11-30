<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountyController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cities');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// A create/edit útvonalaknak a publikus show elé kell kerülniük,
// különben a "cities/create" a cities/{city}-re illeszkedne.
Route::middleware('api.token')->group(function () {
    Route::resource('cities', CityController::class)->except(['index', 'show']);
    Route::resource('counties', CountyController::class)->except(['index', 'show']);
});

Route::resource('cities', CityController::class)->only(['index', 'show']);
Route::resource('counties', CountyController::class)->only(['index', 'show']);
