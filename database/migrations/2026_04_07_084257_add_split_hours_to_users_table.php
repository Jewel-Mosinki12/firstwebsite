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
        Schema::table('users', function (Blueprint $table) {
            // 1. Add the Max Hours limit (10 for TAs, 13 for Demos)
            // We place it after 'role' for better organization in phpMyAdmin
            $table->integer('max_hours')->default(10)->after('role');

            // 2. Add tracking for progress
            $table->integer('cs_hours_completed')->default(0);
            $table->integer('ict_hours_completed')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop all three columns to return the table to its original state
            $table->dropColumn(['max_hours', 'cs_hours_completed', 'ict_hours_completed']);
        });
    }
};