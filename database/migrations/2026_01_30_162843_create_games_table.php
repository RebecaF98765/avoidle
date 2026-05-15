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
    Schema::create('games', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('word_id')->constrained()->cascadeOnDelete();
        $table->unsignedTinyInteger('word_length');
        $table->string('mode'); // daily, battle
        $table->string('status')->default('active');
        $table->boolean('won')->nullable();
        $table->unsignedTinyInteger('attempts_count')->default(0);
        $table->timestamp('started_at')->useCurrent();
        $table->timestamp('finished_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
