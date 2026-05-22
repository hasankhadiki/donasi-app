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
        // alter tabel donations set campaign_id nullable
        Schema::table('donations', function (Blueprint $table) {
            $table->unsignedBigInteger('campaign_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // alter tabel donations set campaign_id not nullable constrained to campaign
        Schema::table('donations', function (Blueprint $table) {
            $table->unsignedBigInteger('campaign_id')->nullable()->change();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
        });
    }
};
