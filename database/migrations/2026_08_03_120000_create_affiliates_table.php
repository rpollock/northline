<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('instagram')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('code')->nullable()->unique();
            $table->decimal('commission_rate', 5, 2)->default(15.00);
            $table->string('status')->default('pending'); // pending, approved, rejected, suspended
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('affiliate_referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('shopify_order_id')->nullable()->index();
            $table->string('shopify_order_name')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_email');
            $table->string('source')->default('coupon'); // coupon, link
            $table->decimal('order_total', 10, 2);
            $table->decimal('commission_amount', 10, 2);
            $table->string('status')->default('pending'); // pending, approved, paid, void
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();

            $table->unique(['affiliate_id', 'order_id']);
            $table->unique(['affiliate_id', 'shopify_order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_referrals');
        Schema::dropIfExists('affiliates');
    }
};
