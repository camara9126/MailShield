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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
                
            // Utilisateur concerné
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // free, premium, business...
            $table->string('plan')->default('free');

            // active, pending, cancelled, expired...
            $table->string('status')->default('active');

            // Période de l'abonnement
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
