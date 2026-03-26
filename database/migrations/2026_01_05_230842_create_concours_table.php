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
        Schema::create('concours', function (Blueprint $table) {
            $table->id();
            $table->string('numero_concours', 50)->unique();
            $table->string('libelle_concours', 255);
            $table->string('session_concours', 50);
            $table->string('cursus', 100)->nullable();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->date('date_examen')->nullable();
            $table->decimal('frais_inscription', 10, 2)->default(0);
            $table->text('description')->nullable();
            $table->enum('status', [
                'a_venir',
                'en_cours',
                'cloture',
                'termine'       
            ])->default('a_venir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('concours');
    }
};
