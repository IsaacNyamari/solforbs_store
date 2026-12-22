<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('gateway_transaction_id')->nullable()->after('reference');
            $table->string('channel')->nullable()->after('status');
            $table->decimal('fees', 12, 2)->nullable()->after('channel');
            $table->timestamp('verified_at')->nullable()->after('fees');
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->foreignId('payment_id')->constrained()->restrictOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reference')->unique();
            $table->unsignedBigInteger('gateway_refund_id')->nullable()->unique();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('KES');
            $table->string('status')->default('unknown');
            $table->string('reason')->nullable();
            $table->string('failure_message')->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['gateway_transaction_id', 'channel', 'fees', 'verified_at']);
        });
    }
};
