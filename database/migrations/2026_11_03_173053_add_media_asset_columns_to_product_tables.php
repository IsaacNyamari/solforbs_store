<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('image_asset_id')->nullable()->after('image_url')->constrained('media_assets')->nullOnDelete();
            $table->index('sku');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->foreignId('media_asset_id')->nullable()->after('url')->constrained('media_assets')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->dropConstrainedForeignId('media_asset_id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['sku']);
            $table->dropConstrainedForeignId('image_asset_id');
        });
    }
};
