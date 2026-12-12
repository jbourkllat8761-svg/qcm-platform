<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void{
        Schema::create('exams', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('titre', 255);
    $table->string('matiere', 100);
    $table->enum('type', ['Exercice', 'Examen'])->index();
    $table->text('description')->nullable();
    $table->unsignedSmallInteger('duree')->nullable();
    $table->dateTime('date_debut')->nullable();
    $table->dateTime('date_fin')->nullable();
    $table->unsignedSmallInteger('tentatives')->nullable();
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
