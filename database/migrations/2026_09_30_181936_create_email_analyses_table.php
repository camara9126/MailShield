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
        Schema::create('email_analyses', function (Blueprint $table) {
            $table->id();

            // Utilisateur ayant effectué l'analyse
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Informations de l'email
            $table->string('sender');
            $table->string('sender_name')->nullable();
            $table->string('subject')->nullable();

            // Résultat du Risk Engine
            $table->unsignedTinyInteger('risk_score');
            $table->string('risk_level');
            $table->text('summary')->nullable();

            // Date de l'analyse
            $table->timestamp('analyzed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_analyses');
    }
};
