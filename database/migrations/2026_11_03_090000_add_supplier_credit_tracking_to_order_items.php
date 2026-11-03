<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table): void {
            $table->decimal('supplier_unit_cost', 10, 2)->nullable()->after('line_total');
            $table->unsignedInteger('supplier_paid_quantity')->default(0)->after('supplier_unit_cost');
            $table->dateTime('supplier_paid_at')->nullable()->after('supplier_paid_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropColumn([
                'supplier_unit_cost',
                'supplier_paid_quantity',
                'supplier_paid_at',
            ]);
        });
    }
};
