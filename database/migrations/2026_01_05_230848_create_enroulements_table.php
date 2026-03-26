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
        Schema::create('enroulements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidat_id')->constrained('candidats')->onDelete('cascade');
            $table->foreignId('concours_id')->constrained('concours')->onDelete('cascade');
            $table->string('numero_inscription', 50)->unique()->nullable();
            $table->string('code_paiement', 100)->unique()->nullable();
            $table->timestamp('date_enroulement')->useCurrent();
            $table->string('qr_code_path')->nullable();
            $table->string('fiche_pdf_path')->nullable();
            $table->string('code_candidat', 50)->nullable();
            $table->enum('status_validation', [
                'en_attente',
                'valide',
                'rejete'
            ])->default('en_attente');
            // Commentaire de l'admin (raison du rejet par exemple)
            $table->text('commentaire_admin')->nullable();
            $table->timestamp('date_validation')->nullable();
             // Un candidat ne peut s'inscrire qu'une seule fois au meme concours
            $table->unique(['candidat_id', 'concours_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enroulements');
    }
};
