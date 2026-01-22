<?php

use App\Http\Controllers\GymController;
use App\Http\Controllers\PlacesController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::apiResource('/gym/prices', GymController::class);
Route::apiResource('/gym/places', PlacesController::class);
Route::apiResource('/gym/store', StoreController::class);
