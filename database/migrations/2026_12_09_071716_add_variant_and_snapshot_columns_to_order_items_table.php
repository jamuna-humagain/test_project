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
         Schema::table('order_items', function (Blueprint $table) {
        $table->foreignId('product_variant_id')
            ->nullable()
            ->after('product_id')
            ->constrained('product_variants')
            ->nullOnDelete();

        $table->string('product_name')->nullable()->after('product_variant_id');

        $table->string('variant_sku')->nullable()->after('product_name');

        $table->json('variant_details')->nullable()->after('variant_sku');

        $table->json('custom_fields')->nullable()->after('variant_details');
    });
}

public function down(): void
{
    Schema::table('order_items', function (Blueprint $table) {
        $table->dropForeign(['product_variant_id']);

        $table->dropColumn([
            'product_variant_id',
            'product_name',
            'variant_sku',
            'variant_details',
            'custom_fields',
        ]);
    });
}
};
