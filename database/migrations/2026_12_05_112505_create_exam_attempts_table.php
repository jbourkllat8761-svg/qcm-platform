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
      Schema::create('exam_attempts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
    $table->unsignedInteger('attempt_number')->default(1);
    $table->dateTime('started_at')->nullable();
    $table->dateTime('submitted_at')->nullable();
    $table->decimal('score', 5, 2)->nullable();
    $table->enum('status', ['en_cours', 'terminé'])->default('en_cours');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};
