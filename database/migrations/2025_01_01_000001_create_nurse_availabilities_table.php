<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('nurse_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nurse_id')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time'); // e.g., 09:00
            $table->time('end_time');   // e.g., 17:00
            $table->boolean('off_duty')->default(false);
            $table->timestamps();

            $table->unique(['nurse_id','date','start_time','end_time']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('nurse_availabilities');
    }
};
