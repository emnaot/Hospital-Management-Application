<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Création de la table patients avec tous les champs nécessaires
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            
            // Numéro de sécurité sociale (unique et obligatoire)
            $table->string('num_securite_sociale', 15)->unique();
            
            // Caisse d'assurance maladie
            $table->string('caisse', 100);
            
            // Nom du patient
            $table->string('nom', 100);
            
            // Prénom du patient
            $table->string('prenom', 100);
            
            // État civil (Célibataire, Marié(e), Divorcé(e), Veuf(ve))
            $table->string('etat_civile', 50);
            
            // Date de naissance
            $table->date('date_naiss');
            
            // Adresse complète du patient
            $table->text('adresse');
            
            // Numéro de téléphone
            $table->string('tel', 20);
            
            // Timestamps automatiques (created_at, updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
