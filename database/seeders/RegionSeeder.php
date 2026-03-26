<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * =====================================================
 * REGIONSEEDER - CRÉER LES 10 RÉGIONS DU CAMEROUN
 * =====================================================
 *
 * EXPLICATION :
 * Un seeder remplit automatiquement la base de données
 * avec des données de base nécessaires au fonctionnement.
 *
 * Ici, on crée les 10 régions administratives du Cameroun.
 *
 * UTILISATION :
 * php artisan db:seed --class=RegionSeeder
 */
class RegionSeeder extends Seeder
{
    public function run(): void
    {
        // Les 10 régions du Cameroun
        $regions = [
            ['code_region' => 'AD', 'nom_region' => 'Adamaoua', 'chef_lieu' => 'Ngaoundéré'],
            ['code_region' => 'CE', 'nom_region' => 'Centre', 'chef_lieu' => 'Yaoundé'],
            ['code_region' => 'ES', 'nom_region' => 'Est', 'chef_lieu' => 'Bertoua'],
            ['code_region' => 'EN', 'nom_region' => 'Extrême-Nord', 'chef_lieu' => 'Maroua'],
            ['code_region' => 'LT', 'nom_region' => 'Littoral', 'chef_lieu' => 'Douala'],
            ['code_region' => 'NO', 'nom_region' => 'Nord', 'chef_lieu' => 'Garoua'],
            ['code_region' => 'NW', 'nom_region' => 'Nord-Ouest', 'chef_lieu' => 'Bamenda'],
            ['code_region' => 'OU', 'nom_region' => 'Ouest', 'chef_lieu' => 'Bafoussam'],
            ['code_region' => 'SU', 'nom_region' => 'Sud', 'chef_lieu' => 'Ebolowa'],
            ['code_region' => 'SW', 'nom_region' => 'Sud-Ouest', 'chef_lieu' => 'Buéa'],
        ];

        // Insérer dans la base de données
        foreach ($regions as $region) {
            DB::table('regions')->insert([
                'code_region' => $region['code_region'],
                'nom_region' => $region['nom_region'],
                'chef_lieu' => $region['chef_lieu'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        echo "✅ 10 régions créées avec succès !\n";
    }
}
