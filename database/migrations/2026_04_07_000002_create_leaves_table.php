<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::create('leaves', function (Blueprint $table) {
        $table->id();
        $table->string('staff_id'); // THIS LINE IS REQUIRED
        $table->date('start_date');
        $table->date('end_date');
        $table->text('reason');
        $table->string('status')->default('Pending');
        $table->timestamps();

        // Connect it to the users table
        $table->foreign('staff_id')->references('staff_id')->on('users')->onDelete('cascade');
    });
}

    public function down(): void {
        Schema::dropIfExists('leaves');
    }
};