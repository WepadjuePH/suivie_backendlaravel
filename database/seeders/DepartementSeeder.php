<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * =====================================================
 * DEPARTEMENTSEEDER - CRÉER LES DÉPARTEMENTS
 * =====================================================
 *
 * EXPLICATION :
 * Les départements sont des divisions administratives
 * rattachées aux régions.
 *
 * UTILISATION :
 * php artisan db:seed --class=DepartementSeeder
 */
class DepartementSeeder extends Seeder
{
    public function run(): void
    {
        $departements = [
            // Littoral
            ['code_departement' => 'WOU', 'nom_departement' => 'Wouri', 'region_id' => 5],
            ['code_departement' => 'MOU', 'nom_departement' => 'Moungo', 'region_id' => 5],
            ['code_departement' => 'NKA', 'nom_departement' => 'Nkam', 'region_id' => 5],
            ['code_departement' => 'SAN', 'nom_departement' => 'Sanaga-Maritime', 'region_id' => 5],

            // Centre
            ['code_departement' => 'MFO', 'nom_departement' => 'Mfoundi', 'region_id' => 2],
            ['code_departement' => 'LEK', 'nom_departement' => 'Lékié', 'region_id' => 2],
            ['code_departement' => 'MBM', 'nom_departement' => 'Mbam-et-Inoubou', 'region_id' => 2],

            // Ouest
            ['code_departement' => 'MEF', 'nom_departement' => 'Menoua', 'region_id' => 8],
            ['code_departement' => 'KOU', 'nom_departement' => 'Koung-Khi', 'region_id' => 8],
            ['code_departement' => 'NDE', 'nom_departement' => 'Ndé', 'region_id' => 8],

            // Autres régions (exemples)
            ['code_departement' => 'FAR', 'nom_departement' => 'Faro', 'region_id' => 6],
            ['code_departement' => 'BUI', 'nom_departement' => 'Bui', 'region_id' => 7],
            ['code_departement' => 'DJA', 'nom_departement' => 'Dja-et-Lobo', 'region_id' => 1],
        ];

        foreach ($departements as $dept) {
            DB::table('departements')->insert([
                'code_departement' => $dept['code_departement'],
                'nom_departement' => $dept['nom_departement'],
                'region_id' => $dept['region_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        echo "✅ Départements créés avec succès !\n";
    }
}
