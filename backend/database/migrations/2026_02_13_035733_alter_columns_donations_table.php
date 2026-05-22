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
        Schema::table('donations', function (Blueprint $table) {
            // Nominal
            $table->unsignedBigInteger('amount')->change();        // nominal donasi input user
            $table->unsignedBigInteger('fee_amount')->default(0);
            $table->unsignedBigInteger('total_amount');  // yang dibayar donor
            $table->unsignedBigInteger('net_amount');    // masuk ke campaign

            // Unique code (untuk transfer manual)
            $table->unsignedInteger('unique_code')
                ->nullable()
                ->comment('3 digit kode unik transfer');

            // Payment
            $table->string('payment_method')->nullable(); // transfer, midtrans, dll
            $table->string('payment_reference')->nullable();
            $table->timestamp('paid_at')->nullable();

            // Indexing untuk performa
            $table->index('status');
            $table->index('campaign_id');
            $table->index('user_id');
            $table->index('unique_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('fee_amount');
            $table->dropColumn('total_amount');
            $table->dropColumn('net_amount');
            $table->dropColumn('unique_code');
            $table->dropColumn('payment_method');
            $table->dropColumn('payment_reference');
            $table->dropColumn('paid_at');
        });
    }
};
