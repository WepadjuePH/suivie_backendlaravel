<?php

namespace Database\Seeders;

use App\Models\User;
use Dotenv\Util\Regex;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         // 1. Régions
        $this->call(RegionSeeder::class);

        // 2. Départements
        $this->call(DepartementSeeder::class);

        // 3. Filières
        $this->call(FiliereSeeder::class);

        // 4. Centres d'examen
        $this->call(CentreExamenSeeder::class);

        // 5. Centres de dépôt
        $this->call(CentreDepotSeeder::class);

        // 6. Admin
        $this->call(AdminSeeder::class);
        $this->call(ConcoursSeeder::class);
    }
}
