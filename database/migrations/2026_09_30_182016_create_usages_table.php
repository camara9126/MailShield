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
        Schema::create('usages', function (Blueprint $table) {
            $table->id();
            
            // Utilisateur concerné
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Type d'utilisation
            // analysis, ai_analysis...
            $table->string('type');

            // Quantité consommée
            $table->unsignedInteger('quantity')->default(1);

            // Date de consommation
            $table->date('date');

            $table->timestamps();

            // Index utile pour les statistiques
            $table->index(['user_id', 'type', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usages');
    }
};
