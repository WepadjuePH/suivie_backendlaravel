<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * =====================================================
 * CENTRE DEPOT SEEDER - CRÉER LES CENTRES DE DÉPÔT
 * =====================================================
 *
 * EXPLICATION :
 * Les centres de dépôt sont les lieux où les candidats
 * déposeront leur dossier physique.
 *
 * UTILISATION :
 * php artisan db:seed --class=CentreDepotSeeder
 */
class CentreDepotSeeder extends Seeder
{
    public function run(): void
    {
        $centres = [
            [
                'code_centre' => 'CD-DLA-01',
                'nom_centre' => 'Centre de dépôt ESTLC Douala',
                'adresse' => 'Campus ESTLC, BP 22 Ambam',
                'ville' => 'Douala',
                'region_id' => 5,
                'telephone' => '+237222482412',
            ],
            [
                'code_centre' => 'CD-YDE-01',
                'nom_centre' => 'Centre de dépôt Yaoundé',
                'adresse' => 'Melen, face ambassade USA',
                'ville' => 'Yaoundé',
                'region_id' => 2,
                'telephone' => '+237222123456',
            ],
            [
                'code_centre' => 'CD-BAF-01',
                'nom_centre' => 'Centre de dépôt Bafoussam',
                'adresse' => 'Rond-point commercial',
                'ville' => 'Bafoussam',
                'region_id' => 8,
                'telephone' => '+237233111222',
            ],
        ];

        foreach ($centres as $centre) {
            DB::table('centres_depot')->insert([
                'nom_centre' => $centre['nom_centre'],
                'adresse' => $centre['adresse'],
                'region_id' => $centre['region_id'],
                'telephone' => $centre['telephone'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        echo "✅ Centres de dépôt créés avec succès !\n";
    }
}
