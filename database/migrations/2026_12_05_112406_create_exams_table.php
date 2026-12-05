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
        Schema::create('exams', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->text('description')->nullable();
    $table->string('subject')->nullable();
    $table->enum('type', ['exercice', 'examen']);
    $table->unsignedInteger('duration')->nullable();
    $table->dateTime('start_at')->nullable();
    $table->dateTime('end_at')->nullable();
    $table->unsignedInteger('max_attempts')->nullable();
    $table->boolean('shuffle_questions')->default(false);
    $table->boolean('shuffle_options')->default(false);
    $table->boolean('show_correct_answers')->default(false);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
