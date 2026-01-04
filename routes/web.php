<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientViewController;

/**
 * Page d'accueil
 */
Route::get('/', function () {
    return view('welcome');
});

/**
 * Routes pour les vues des patients
 * Ces routes affichent les pages HTML avec les composants Vue.js
 */

// Route pour afficher la liste des patients
Route::get('/patients/liste', [PatientViewController::class, 'liste'])->name('patients.liste');

// Route pour afficher le formulaire de création d'un patient
Route::get('/patients/create', [PatientViewController::class, 'create'])->name('patients.create');

// Route pour afficher le formulaire de modification d'un patient
Route::get('/patients/edit/{id}', [PatientViewController::class, 'edit'])->name('patients.edit');
