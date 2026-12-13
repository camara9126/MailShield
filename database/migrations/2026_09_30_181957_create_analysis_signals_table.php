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
        Schema::create('analysis_signals', function (Blueprint $table) {
            $table->id();
            
            // Analyse à laquelle appartient le signal
            $table->foreignId('email_analysis_id')->constrained('email_analyses')->cascadeOnDelete();

            // Catégorie du signal
            // sender, link, content, context, behavior, attachment
            $table->string('category');

            // Nombre de points attribués par le Risk Engine
            $table->unsignedTinyInteger('points')->default(0);

            // Description du signal
            $table->text('message');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analysis_signals');
    }
};
