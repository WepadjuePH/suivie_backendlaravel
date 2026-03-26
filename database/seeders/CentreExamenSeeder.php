<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * =====================================================
 * CENTRE EXAMEN SEEDER - CRÉER LES CENTRES D'EXAMEN
 * =====================================================
 *
 * EXPLICATION :
 * Les centres d'examen sont les lieux où les candidats
 * passeront leur examen de concours.
 *
 * UTILISATION :
 * php artisan db:seed --class=CentreExamenSeeder
 */
class CentreExamenSeeder extends Seeder
{
    public function run(): void
    {
        $centres = [
            [
                'code_centre' => 'CE-DLA-01',
                'nom_centre' => 'Centre d\'examen de Douala - ESTLC',
                'adresse' => 'BP 22 Ambam, Douala',
                'ville' => 'Douala',
                'region_id' => 5, // Littoral
                'capacite' => 200,
            ],
            [
                'code_centre' => 'CE-YDE-01',
                'nom_centre' => 'Centre d\'examen de Yaoundé',
                'adresse' => 'Quartier Melen, Yaoundé',
                'ville' => 'Yaoundé',
                'region_id' => 2, // Centre
                'capacite' => 150,
            ],
            [
                'code_centre' => 'CE-BAF-01',
                'nom_centre' => 'Centre d\'examen de Bafoussam',
                'adresse' => 'Avenue Kennedy, Bafoussam',
                'ville' => 'Bafoussam',
                'region_id' => 8, // Ouest
                'capacite' => 100,
            ],
            [
                'code_centre' => 'CE-GRA-01',
                'nom_centre' => 'Centre d\'examen de Garoua',
                'adresse' => 'Quartier Pouloubere, Garoua',
                'ville' => 'Garoua',
                'region_id' => 6, // Nord
                'capacite' => 80,
            ],
        ];

        foreach ($centres as $centre) {
            DB::table('centres_examen')->insert([
                'code_centre' => $centre['code_centre'],
                'nom_centre' => $centre['nom_centre'],
                'adresse' => $centre['adresse'],
                'region_id' => $centre['region_id'],
                'capacite' => $centre['capacite'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        echo "✅ Centres d'examen créés avec succès !\n";
    }
}
