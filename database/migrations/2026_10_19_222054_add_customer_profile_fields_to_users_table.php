<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 40)->nullable()->after('email');
            $table->string('shipping_line1')->nullable()->after('phone');
            $table->string('shipping_line2')->nullable()->after('shipping_line1');
            $table->string('shipping_city', 120)->nullable()->after('shipping_line2');
            $table->string('shipping_county', 120)->nullable()->after('shipping_city');
            $table->string('shipping_postcode', 20)->nullable()->after('shipping_county');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'shipping_line1',
                'shipping_line2',
                'shipping_city',
                'shipping_county',
                'shipping_postcode',
            ]);
        });
    }
};
