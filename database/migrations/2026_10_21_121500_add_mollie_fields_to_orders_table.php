<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('mollie_payment_id')->nullable()->unique()->after('fena_hashed_id');
            $table->string('mollie_payment_status')->nullable()->after('mollie_payment_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['mollie_payment_id', 'mollie_payment_status']);
        });
    }
};
