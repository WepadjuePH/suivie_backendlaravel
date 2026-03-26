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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidat_id')->constrained('candidats')->onDelete('cascade');
              $table->enum('type_document', [
                'cni',
                'acte_naissance',
                'diplome',
                'certificat_medical',
                'photo_identite',
                'recu_bancaire',
                'enveloppe_affranchie',
                'autre'
            ]);
            $table->string('nom_fichier', 255);
            $table->string('chemin_fichier', 500);
            $table->integer('taille_fichier')->nullable();
            $table->string('type_mime', 100)->nullable();
            $table->timestamp('date_upload')->useCurrent();
            $table->enum('status_validation', [
                'en_attente',   // En attente de verification
                'valide',       // Document verifie et accepte
                'rejete',       // Document rejete (mauvaise qualite, non conforme)
                'a_remplacer'   // Document e remplacer par le candidat
            ])->default('en_attente');
          // raison du rejet
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
