<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('external_variant_id')->nullable()->unique()->after('slug');
            $table->boolean('is_listed')->default(true)->after('is_featured');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->string('handoff_token_hash', 64)->nullable()->unique()->after('status');
            $table->timestamp('handoff_expires_at')->nullable()->after('handoff_token_hash');
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['handoff_token_hash', 'handoff_expires_at']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['external_variant_id', 'is_listed']);
        });
    }
};
