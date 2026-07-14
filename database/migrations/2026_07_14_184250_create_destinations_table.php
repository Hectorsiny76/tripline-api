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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->date('duration');
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('easy');
            $table->float('base_price');
            $table->unsignedBigInteger('capacity');
            $table->foreignId('operator_id')->constrained('operators')->cascadeOnDelete();
            $table->json('activities');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
