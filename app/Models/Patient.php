<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modèle Patient
 * 
 * Représente un patient de l'hôpital avec toutes ses informations personnelles
 * et médicales (numéro de sécurité sociale, caisse, état civil, etc.)
 */
class Patient extends Model
{
    use HasFactory;

    /**
     * Le nom de la table associée au modèle
     *
     * @var string
     */
    protected $table = 'patients';

    /**
     * Les attributs qui peuvent être assignés en masse
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'num_securite_sociale',
        'caisse',
        'nom',
        'prenom',
        'etat_civile',
        'date_naiss',
        'adresse',
        'tel',
    ];

    /**
     * Les attributs qui doivent être castés en types natifs
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_naiss' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Accesseur pour obtenir le nom complet du patient
     *
     * @return string
     */
    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    /**
     * Accesseur pour calculer l'âge du patient
     *
     * @return int
     */
    public function getAgeAttribute(): int
    {
        return $this->date_naiss->age;
    }
}
