<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method', 40)->nullable()->index()->after('notes');
            $table->string('fena_payment_id')->nullable()->index()->after('stripe_payment_intent_id');
            $table->string('fena_hashed_id')->nullable()->index()->after('fena_payment_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'fena_payment_id', 'fena_hashed_id']);
        });
    }
};
