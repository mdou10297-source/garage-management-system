<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VehiculeController;
use App\Http\Controllers\Api\TechnicienController;
use App\Http\Controllers\Api\ReparationController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes API pour les ressources
Route::apiResource('vehicules', VehiculeController::class);
Route::apiResource('techniciens', TechnicienController::class);
Route::apiResource('reparations', ReparationController::class);