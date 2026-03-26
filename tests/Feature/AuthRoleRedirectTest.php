<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthRoleRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_redirects_to_admin_dashboard()
    {
        $this->seed();

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin2@example.com',
            'password' => Hash::make('adminpass'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin2@example.com',
            'password' => 'adminpass',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        // After redirect, session should persist; access protected admin page
        $this->followRedirects($response)->assertSeeText('Paiements');
    }

    public function test_candidate_login_persists_session_and_access_candidate_dashboard()
    {
        $this->seed();

        $concours = \App\Models\Concours::create([
            'numero_concours' => 'TMP2026',
            'libelle_concours' => 'TMP',
            'session_concours' => '2026',
            'cursus' => 'LICENCE',
            'date_debut' => now(),
            'date_fin' => now()->addDays(30),
            'date_examen' => now()->addDays(60),
            'frais_inscription' => 1000,
            'description' => 'tmp',
            'status' => 'en_cours',
        ]);

        $response = $this->post('/register', [
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'testuser@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'telephone' => '0123456789',
            'code_concours' => 'TMP2026',
        ]);

        $response->assertRedirect(route('candidate.dashboard'));

        // Now logout and try to login
        auth()->logout();

        $response = $this->post('/login', [
            'email' => 'testuser@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('candidate.dashboard'));
        $this->followRedirects($response)->assertSeeText('Tableau de bord');
    }
}
