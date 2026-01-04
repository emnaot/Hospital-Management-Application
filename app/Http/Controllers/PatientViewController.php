<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur pour les vues web des patients
 * 
 * Gère l'affichage des pages HTML pour la gestion des patients
 */
class PatientViewController extends Controller
{
    /**
     * Affiche la page de liste des patients
     * 
     * @return View
     */
    public function liste(): View
    {
        return view('patients.liste');
    }

    /**
     * Affiche la page de création d'un nouveau patient
     * 
     * @return View
     */
    public function create(): View
    {
        return view('patients.create');
    }

    /**
     * Affiche la page de modification d'un patient
     * 
     * @param int $id ID du patient à modifier
     * @return View
     */
    public function edit(int $id): View
    {
        return view('patients.edit', ['patientId' => $id]);
    }
}
