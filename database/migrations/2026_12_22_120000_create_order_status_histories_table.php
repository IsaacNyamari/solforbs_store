<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status');
            $table->timestamp('created_at')->nullable();
        });

        // "completed" is now called "delivered".
        DB::table('orders')->where('status', 'completed')->update(['status' => 'delivered']);

        // Give existing paid orders a starting point for their progress tracker.
        DB::table('order_status_histories')->insertUsing(
            ['order_id', 'status', 'created_at'],
            DB::table('orders')->where('payment_status', 'paid')->select('id', 'status', 'updated_at'),
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
        DB::table('orders')->where('status', 'delivered')->update(['status' => 'completed']);
    }
};
