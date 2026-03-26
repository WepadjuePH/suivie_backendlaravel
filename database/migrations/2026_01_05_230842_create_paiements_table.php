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
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enroulement_id');
            //numero du reçu bancaire
            $table->string('code_paiement', 100)->unique();
            $table->decimal('montant', 10, 2);
            $table->date('date_paiement');
            // Mode de paiement
            $table->enum('mode_paiement', [
                'banque',
                'mobile_money',
                'autres'
            ])->default('banque');
            $table->string('operateur', 50)->nullable(); // Ex: "Orange Money", "MTN"
            $table->string('recu_bancaire_path')->nullable();
            $table->enum('status', [
                'en_attente',
                'valide',
                'rejete',
                'rembourse'
            ])->default('en_attente');
            $table->text('commentaire')->nullable();
            $table->timestamp('date_validation')->nullable();
            $table->unsignedBigInteger('valide_par')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
