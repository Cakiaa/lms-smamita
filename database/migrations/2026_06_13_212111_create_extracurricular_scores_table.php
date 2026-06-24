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
        Schema::create('extracurricular_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('extracurricular_id')->constrained()->cascadeOnDelete();
            $table->string('academic_year', 10);
            $table->tinyInteger('semester');
            $table->unsignedTinyInteger('score')->default(0); // 0–100
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['student_id','extracurricular_id','academic_year','semester'], 'unique_ekskul_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extracurricular_scores');
    }
};
