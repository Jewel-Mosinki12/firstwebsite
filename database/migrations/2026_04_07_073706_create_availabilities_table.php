<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * This creates the 'availabilities' table with exact UB system constraints.
     */
    public function up(): void
    {
        Schema::create('availabilities', function (Blueprint $table) {
            // 1. Primary Key
            $table->id();

            // 2. Foreign Key (Linking to staff_id instead of auto-increment ID)
            // We use string(9) to match your User table's staff_id format
            $table->string('user_id', 9); 
            $table->foreign('user_id')
                  ->references('staff_id')
                  ->on('users')
                  ->onDelete('cascade');

            // 3. Day of the Week (Strict Enum for validation)
            $table->enum('day', ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']);

            // 4. Precise Time Windows
            $table->time('start_time');
            $table->time('end_time');

            // 5. Module Type (Defaulting to ICT as per system rules)
            $table->string('type')->default('ICT'); 

            // 6. Standard Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('availabilities');
    }
};