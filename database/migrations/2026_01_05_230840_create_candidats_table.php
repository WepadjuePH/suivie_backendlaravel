<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('candidats', function (Blueprint $table) {
            $table->id();
            // Lien vers la table users (authentification)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('matricule_candidat', 50)->unique()->nullable();
            // === INFORMATIONS PERSONNELLES ===
            $table->string('nom_candidat', 100);
            $table->string('prenom_candidat', 100);
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance', 100)->nullable();
            $table->enum('sexe', ['Masculin', 'Feminin'])->nullable();
            $table->string('nationalite', 100)->default('Cameroun');
            $table->string('region_origine', 100)->nullable();
            $table->string('departement_origine', 100)->nullable();
            $table->string('cni', 50)->nullable();
            $table->string('telephone', 20);
            $table->string('email', 150)->unique();
            $table->text('adresse')->nullable();
            $table->enum('langue', ['Francais', 'Anglais'])->default('Francais');
            // === INFORMATIONS FAMILIALES ===
            $table->string('nom_pere', 150)->nullable();
            $table->string('telephone_pere', 20)->nullable();
            $table->string('nom_mere', 150)->nullable();
            $table->string('telephone_mere', 20)->nullable();
            $table->string('photo')->nullable();
            // en_attente, paiement_valide, enroulement_complet, valide, rejete
            $table->enum('status', [
                'en_attente',
                'paiement_valide',
                'enroulement_complet',
                'valide',
                'rejete'
            ])->default('en_attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidats');
    }
};
