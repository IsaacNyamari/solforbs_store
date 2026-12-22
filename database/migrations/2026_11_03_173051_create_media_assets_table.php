<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->text('source_url');
            $table->char('source_url_hash', 64)->unique();
            $table->string('source_host')->nullable()->index();
            $table->string('status')->default('pending')->index();
            $table->boolean('permanent_failure')->default(false);
            $table->unsignedInteger('attempts')->default(0);
            $table->string('path')->nullable();
            $table->json('variants')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->unsignedBigInteger('variants_size_bytes')->nullable();
            $table->char('checksum', 64)->nullable()->index();
            $table->text('error')->nullable();
            $table->timestamp('last_attempted_at')->nullable();
            $table->timestamp('downloaded_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};
