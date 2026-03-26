<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Concours;

class ConcoursSeeder extends Seeder
{
    public function run(): void
    {
        Concours::create([
            'numero_concours' => 'ESTLC2026',
            'libelle_concours' => "Concours d'entrée ESTLC 2026",
            'session_concours' => '2026',
            'cursus' => 'LICENCE',
            'date_debut' => '2026-01-01',
            'date_fin' => '2026-03-31',
            'date_examen' => '2026-04-15',
            'frais_inscription' => 25000,
            'description' => 'Concours d\'entrée 2026',
            'status' => 'en_cours',
        ]);
    }
}
