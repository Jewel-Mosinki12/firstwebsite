<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up()
{
    Schema::create('academic_sessions', function (Blueprint $table) {
        $table->id();
        
        // This must match exactly what is in your 'modules' table
        // If your modules table uses 'module_code' as the primary key:
        $table->string('module_id'); 
        $table->foreign('module_id')->references('module_code')->on('modules')->onDelete('cascade');
        
        $table->string('day');
        $table->string('time_slot');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_sessions');
    }
};
