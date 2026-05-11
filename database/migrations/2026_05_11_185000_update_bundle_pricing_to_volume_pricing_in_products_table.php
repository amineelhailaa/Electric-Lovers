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
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['bundle_quantity', 'bundle_price']);
            $table->json('volume_prices')->nullable()->after('old_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('volume_prices');
            $table->integer('bundle_quantity')->nullable();
            $table->decimal('bundle_price', 10, 2)->nullable();
        });
    }
};
