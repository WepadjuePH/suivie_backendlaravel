<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * =====================================================
 * ADMIN SEEDER - CRÉER UN COMPTE ADMIN PAR DÉFAUT
 * =====================================================
 *
 * EXPLICATION :
 * Crée un compte administrateur pour pouvoir se connecter
 * et gérer le système (créer concours, valider paiements, etc.)
 *
 * IDENTIFIANTS :
 * Email : admin@estlc.cm
 * Password : Admin@2025
 *
 * UTILISATION :
 * php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'prince',
            'email' => 'prince@gmail.com',
            'password' => Hash::make('Prince@2025'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}
