<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Paiement;
use App\Models\Concours;
use App\Models\Filiere;
use App\Models\CentreExamen;
use App\Models\CentreDepot;
use Illuminate\Support\Facades\Hash;

class CandidateEndToEndTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_register_declare_payment_admin_validate_complete_enroulement()
    {
        // Seed required data
        $this->seed(); // DatabaseSeeder seeds filieres, centres, concours, etc.

        $concours = Concours::where('numero_concours', 'ESTLC2026')->first();
        $this->assertNotNull($concours);

        // 1) Register
        $response = $this->get(route('register'));
        $response->assertStatus(200);

        $registerData = [
            'nom' => 'Doe',
            'prenom' => 'John',
            'email' => 'john@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'telephone' => '0123456789',
            'code_concours' => $concours->numero_concours,
        ];

        $response = $this->post(route('register.post'), $registerData);
        $response->assertRedirect(route('candidate.dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'john@example.com', 'role' => 'candidat']);
        $user = User::where('email', 'john@example.com')->first();
        $this->assertNotNull($user);

        // 2) Declare payment
        $this->actingAs($user);
        $response = $this->get(route('candidate.payer.form'));
        $response->assertStatus(200);

        $response = $this->post(route('candidate.payer.store'), [
            'code_concours' => $concours->numero_concours,
            'montant_paye' => $concours->frais_inscription,
        ]);

        $response->assertRedirect(route('candidate.dashboard'));

        $this->assertDatabaseHas('paiements', ['montant' => $concours->frais_inscription, 'status' => 'en_attente']);
        $paiement = Paiement::first();
        $this->assertNotNull($paiement);

        // 3) Admin validates the payment
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('adminpass'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);
        $response = $this->post('/admin/valider-paiement/' . $paiement->id);
        $response->assertRedirect();

        $this->assertDatabaseHas('paiements', ['id' => $paiement->id, 'status' => 'valide']);

        $paiement->refresh();
        $enroulement = $paiement->enroulement;
        $this->assertEquals('valide', $enroulement->status_validation);
        $this->assertEquals('paiement_valide', $enroulement->candidat->status);

        // 4) Complete enroulement as candidate
        // Re-authenticate candidate with fresh data after admin validation
        $user = $user->fresh();
        $this->actingAs($user);

        $filiereId = Filiere::first()->id;
        $centreExamenId = CentreExamen::first()->id;
        $centreDepotId = CentreDepot::first()->id;

        $enrData = [
            'date_naissance' => '2000-01-01',
            'lieu_naissance' => 'Ville',
            'sexe' => 'Masculin',
            'nationalite' => 'Francais',
            'langue' => 'Francais',
            'nom_pere' => 'PERE',
            'nom_mere' => 'MERE',
            'filiere_id' => $filiereId,
            'diplome_admission' => 'BAC',
            'mention' => 'PASSABLE',
            'annee_diplome' => 2020,
            'etablissement_origine' => 'Lycée',
            'centre_examen_id' => $centreExamenId,
            'centre_depot_id' => $centreDepotId,
        ];

        $response = $this->post(route('candidate.enroulement.store'), $enrData);
        $response->assertRedirect(route('candidate.dashboard'));

        $this->assertDatabaseHas('candidats', ['email' => 'john@example.com', 'status' => 'enroulement_complet']);
        $this->assertDatabaseHas('informations_academiques', ['diplome_admission' => 'BAC']);
    }
}
