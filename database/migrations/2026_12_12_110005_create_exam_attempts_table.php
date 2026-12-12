<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('started_at');
            $table->dateTime('finished_at')->nullable();
            $table->decimal('note', 5, 2)->nullable();
            $table->enum('statut', ['en_cours', 'termine'])->default('en_cours');
            $table->boolean('auto_submitted')->default(false);
            $table->unsignedSmallInteger('warnings')->default(0);
            $table->json('ordre_questions')->nullable();
            $table->json('ordre_options')->nullable();
            $table->timestamps();

            $table->index(['exam_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};
