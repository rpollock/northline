<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('stock')->nullable()->after('price');
            $table->boolean('allow_out_of_stock')->default(false)->after('stock');
        });

        DB::table('products')
            ->where('external_variant_id', '58295343743311')
            ->update([
                'stock' => 0,
                'allow_out_of_stock' => false,
            ]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock', 'allow_out_of_stock']);
        });
    }
};
