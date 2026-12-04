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
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            // Lien vers le client (si le client est supprimé, ses interventions aussi)
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            // Lien vers l'artisan (utile pour filtrer plus tard)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('intervention_date');
            $table->string('status')->default('en_attente'); // en_attente, en_cours, termine
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
