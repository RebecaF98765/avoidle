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
        Schema::create('battle_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // per unir-se
            $table->string('status')->default('waiting'); // waiting, active, finished

            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

            $table->foreignId('word_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('word_length'); // 5,6,7

            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('battle_rooms');
    }
};
