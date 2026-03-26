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
        Schema::create('informations_academiques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidat_id')->unique()->constrained('candidats')->onDelete('cascade');
            $table->foreignId('filiere_id')->nullable()->constrained('filieres')->onDelete('set null');
            // Diplome d'admission (ex: "DUT/DEUP GMP", "BAC C", "Licence")
            $table->string('diplome_admission', 200)->nullable();
            $table->enum('mention', [
                'PASSABLE',
                'ASSEZ_BIEN',
                'BIEN',
                'TRES_BIEN',
                'NON_APPLICABLE'
            ])->nullable();
            $table->year('annee_diplome')->nullable();
            $table->string('etablissement_origine', 255)->nullable();
            $table->foreignId('centre_examen_id')->nullable()->constrained('centres_examen')->onDelete('set null');
            $table->foreignId('centre_depot_id')->nullable()->constrained('centres_depot')->onDelete('set null');
            $table->text('observations')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informations_academiques');
    }
};
