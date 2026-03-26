<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * =====================================================
 * FILIERE SEEDER - CRÉER LES FILIÈRES
 * =====================================================
 *
 * EXPLICATION :
 * Les filières sont les formations disponibles à ESTLC.
 * Exemple : Génie Logiciel, Transport-Logistique, etc.
 *
 * UTILISATION :
 * php artisan db:seed --class=FiliereSeeder
 */
class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            [
                'code_filiere' => 'AMA',
                'libelle_filiere' => 'Administration et Management des Affaires',
                'description_filiere' => 'Formation en gestion d\'entreprise et management',
                'departement_id' => 1, // Premier département
            ],
            [
                'code_filiere' => 'GL',
                'libelle_filiere' => 'Génie Logiciel',
                'description_filiere' => 'Formation en développement informatique',
                'departement_id' => 1,
            ],
            [
                'code_filiere' => 'TL',
                'libelle_filiere' => 'Transport et Logistique',
                'description_filiere' => 'Formation en gestion des transports',
                'departement_id' => 2,
            ],
            [
                'code_filiere' => 'GC',
                'libelle_filiere' => 'Génie Civil',
                'description_filiere' => 'Formation en construction et bâtiment',
                'departement_id' => 2,
            ],
            [
                'code_filiere' => 'ELN',
                'libelle_filiere' => 'Électronique',
                'description_filiere' => 'Formation en systèmes électroniques',
                'departement_id' => 3,
            ],
            [
                'code_filiere' => 'COM',
                'libelle_filiere' => 'Commerce International',
                'description_filiere' => 'Formation en commerce et export',
                'departement_id' => 3,
            ],
        ];

        foreach ($filieres as $filiere) {
            DB::table('filieres')->insert([
                'departement_id' => $filiere['departement_id'],
                'code_filiere' => $filiere['code_filiere'],
                'libelle_filiere' => $filiere['libelle_filiere'],
                'description_filiere' => $filiere['description_filiere'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        echo "✅ Filières créées avec succès !\n";
    }
}
