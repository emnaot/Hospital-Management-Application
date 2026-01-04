<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Patient;
use Faker\Factory as Faker;

/**
 * Seeder pour la table patients
 * 
 * Génère des données de test réalistes pour les patients de l'hôpital
 */
class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Génère 20 patients avec des données aléatoires mais réalistes
     */
    public function run(): void
    {
        // Initialisation de Faker avec la locale française
        $faker = Faker::create('fr_FR');
        
        // Liste des caisses d'assurance maladie en France
        $caisses = [
            'CPAM - Caisse Primaire d\'Assurance Maladie',
            'MSA - Mutualité Sociale Agricole',
            'RSI - Régime Social des Indépendants',
            'MGEN - Mutuelle Générale de l\'Éducation Nationale',
            'MAIF - Mutuelle Assurance Instituteur France',
        ];
        
        // Liste des états civils possibles
        $etatsCivils = [
            'Célibataire',
            'Marié(e)',
            'Divorcé(e)',
            'Veuf(ve)',
            'Pacsé(e)',
        ];
        
        // Génération de 20 patients
        for ($i = 0; $i < 20; $i++) {
            Patient::create([
                // Génération d'un numéro de sécurité sociale français (format simplifié)
                // Format: 1 ou 2 (sexe) + AA (année) + MM (mois) + département + commune + ordre
                'num_securite_sociale' => $faker->unique()->numerify(
                    $faker->randomElement(['1', '2']) . 
                    $faker->numberBetween(50, 99) . 
                    $faker->numberBetween(1, 12) . 
                    $faker->numberBetween(1, 99) . 
                    $faker->numberBetween(100, 999) . 
                    $faker->numberBetween(1, 999)
                ),
                
                // Sélection aléatoire d'une caisse
                'caisse' => $faker->randomElement($caisses),
                
                // Nom de famille français
                'nom' => strtoupper($faker->lastName),
                
                // Prénom français
                'prenom' => $faker->firstName,
                
                // État civil aléatoire
                'etat_civile' => $faker->randomElement($etatsCivils),
                
                // Date de naissance entre 1940 et 2020
                'date_naiss' => $faker->dateTimeBetween('-80 years', '-3 years')->format('Y-m-d'),
                
                // Adresse complète française
                'adresse' => $faker->streetAddress . ', ' . 
                            $faker->postcode . ' ' . 
                            $faker->city,
                
                // Numéro de téléphone français
                'tel' => $faker->phoneNumber,
            ]);
        }
        
        // Message de confirmation dans la console
        $this->command->info('20 patients ont été créés avec succès !');
    }
}
