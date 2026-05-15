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
        Schema::create('battle_players', function (Blueprint $table) {
            $table->id();

            $table->foreignId('battle_room_id')->constrained('battle_rooms')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->boolean('ready')->default(false);
            $table->unsignedTinyInteger('attempts_count')->default(0);
            $table->unsignedInteger('time_seconds')->default(0);
            $table->boolean('won')->nullable();

            $table->timestamps();

            $table->unique(['battle_room_id', 'user_id']); // no duplicats
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('battle_players');
    }
};
