<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routes web pour l'interface utilisateur
Route::resource('vehicules', App\Http\Controllers\VehiculeController::class);
Route::resource('techniciens', App\Http\Controllers\TechnicienController::class);
Route::resource('reparations', App\Http\Controllers\ReparationController::class);

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});