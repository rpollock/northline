<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('stripe_checkout_session_id')->nullable()->unique()->after('notes');
            $table->string('stripe_payment_intent_id')->nullable()->index()->after('stripe_checkout_session_id');
            $table->timestamp('paid_at')->nullable()->after('stripe_payment_intent_id');

            $table->string('shipping_method')->nullable()->after('paid_at');
            $table->string('shipping_method_label')->nullable()->after('shipping_method');
            $table->decimal('shipping_amount', 10, 2)->default(0)->after('shipping_method_label');

            $table->string('shipping_line1')->nullable()->after('shipping_amount');
            $table->string('shipping_line2')->nullable()->after('shipping_line1');
            $table->string('shipping_city')->nullable()->after('shipping_line2');
            $table->string('shipping_county')->nullable()->after('shipping_city');
            $table->string('shipping_postcode')->nullable()->after('shipping_county');
            $table->string('shipping_country', 2)->default('GB')->after('shipping_postcode');

            $table->string('royal_mail_shipment_id')->nullable()->after('shipping_country');
            $table->string('royal_mail_tracking_number')->nullable()->index()->after('royal_mail_shipment_id');
            $table->string('royal_mail_service_code')->nullable()->after('royal_mail_tracking_number');
            $table->string('royal_mail_label_path')->nullable()->after('royal_mail_service_code');
            $table->timestamp('shipped_at')->nullable()->after('royal_mail_label_path');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'stripe_checkout_session_id',
                'stripe_payment_intent_id',
                'paid_at',
                'shipping_method',
                'shipping_method_label',
                'shipping_amount',
                'shipping_line1',
                'shipping_line2',
                'shipping_city',
                'shipping_county',
                'shipping_postcode',
                'shipping_country',
                'royal_mail_shipment_id',
                'royal_mail_tracking_number',
                'royal_mail_service_code',
                'royal_mail_label_path',
                'shipped_at',
            ]);
        });
    }
};
