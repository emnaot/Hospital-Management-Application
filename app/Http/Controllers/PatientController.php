<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

/**
 * Contrôleur API pour la gestion des patients
 * 
 * Gère toutes les opérations CRUD (Create, Read, Update, Delete) 
 * pour les patients via une API REST
 */
class PatientController extends Controller
{
    /**
     * Affiche la liste de tous les patients
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            // Récupération de tous les patients avec pagination
            $patients = Patient::orderBy('created_at', 'desc')->paginate(15);
            
            return response()->json([
                'success' => true,
                'message' => 'Liste des patients récupérée avec succès',
                'data' => $patients
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des patients',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Enregistre un nouveau patient dans la base de données
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validation des données entrantes
        $validator = Validator::make($request->all(), [
            'num_securite_sociale' => 'required|string|max:15|unique:patients,num_securite_sociale',
            'caisse' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'etat_civile' => 'required|string|max:50',
            'date_naiss' => 'required|date|before:today',
            'adresse' => 'required|string',
            'tel' => 'required|string|max:20',
        ], [
            // Messages d'erreur personnalisés en français
            'num_securite_sociale.required' => 'Le numéro de sécurité sociale est obligatoire',
            'num_securite_sociale.unique' => 'Ce numéro de sécurité sociale existe déjà',
            'caisse.required' => 'La caisse est obligatoire',
            'nom.required' => 'Le nom est obligatoire',
            'prenom.required' => 'Le prénom est obligatoire',
            'etat_civile.required' => 'L\'état civil est obligatoire',
            'date_naiss.required' => 'La date de naissance est obligatoire',
            'date_naiss.before' => 'La date de naissance doit être antérieure à aujourd\'hui',
            'adresse.required' => 'L\'adresse est obligatoire',
            'tel.required' => 'Le téléphone est obligatoire',
        ]);

        // Si la validation échoue, retourner les erreurs
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Création du nouveau patient
            $patient = Patient::create($request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Patient créé avec succès',
                'data' => $patient
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du patient',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Affiche les détails d'un patient spécifique
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        try {
            // Recherche du patient par son ID
            $patient = Patient::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'message' => 'Patient récupéré avec succès',
                'data' => $patient
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du patient',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Met à jour les informations d'un patient existant
     * 
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            // Recherche du patient
            $patient = Patient::findOrFail($id);
            
            // Validation des données avec règle unique qui ignore le patient actuel
            $validator = Validator::make($request->all(), [
                'num_securite_sociale' => 'sometimes|required|string|max:15|unique:patients,num_securite_sociale,' . $id,
                'caisse' => 'sometimes|required|string|max:100',
                'nom' => 'sometimes|required|string|max:100',
                'prenom' => 'sometimes|required|string|max:100',
                'etat_civile' => 'sometimes|required|string|max:50',
                'date_naiss' => 'sometimes|required|date|before:today',
                'adresse' => 'sometimes|required|string',
                'tel' => 'sometimes|required|string|max:20',
            ], [
                'num_securite_sociale.unique' => 'Ce numéro de sécurité sociale existe déjà',
                'date_naiss.before' => 'La date de naissance doit être antérieure à aujourd\'hui',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Mise à jour du patient
            $patient->update($request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Patient mis à jour avec succès',
                'data' => $patient
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du patient',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprime un patient de la base de données
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            // Recherche et suppression du patient
            $patient = Patient::findOrFail($id);
            $patient->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Patient supprimé avec succès',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du patient',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
