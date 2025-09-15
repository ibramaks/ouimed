<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            // Student = user with role: student
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            // Nurse = user with role: nurse
            $table->foreignId('nurse_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('scheduled_at'); // exact slot time
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed', 'missed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->boolean('emergency')->default(false);
            $table->string('missed_reason')->nullable();

            $table->unique(['nurse_id','scheduled_at']); // prevent double book of same nurse/time
        });
    }

    public function down(): void {
        Schema::dropIfExists('appointments');
    }
};
