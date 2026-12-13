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
        Schema::table('subscriptions', function (Blueprint $table) {
             $table->text('payment_url')->nullable();
            $table->timestamp('payment_sent_at')->nullable();
            $table->timestamp('payment_confirmed_at')->nullable();
            $table->text('admin_note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn([
            'payment_url',
            'payment_sent_at',
            'payment_confirmed_at',
            'admin_note',
        ]);
        });
    }
};
