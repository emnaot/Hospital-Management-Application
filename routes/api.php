<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;

/**
 * Routes API pour la gestion des patients
 * 
 * Toutes ces routes sont préfixées par /api
 * Exemple: /api/patients
 */

// Route pour obtenir l'utilisateur authentifié (route par défaut Laravel)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/**
 * Routes API RESTful pour les patients
 * 
 * GET    /api/patients         - Liste tous les patients (index)
 * POST   /api/patients         - Crée un nouveau patient (store)
 * GET    /api/patients/{id}    - Affiche un patient spécifique (show)
 * PUT    /api/patients/{id}    - Met à jour un patient (update)
 * DELETE /api/patients/{id}    - Supprime un patient (destroy)
 */
Route::apiResource('patients', PatientController::class);

