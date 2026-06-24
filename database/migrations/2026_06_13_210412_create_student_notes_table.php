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
        Schema::create('student_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('written_by')->constrained('users')->cascadeOnDelete();
            $table->enum('category', ['akademik', 'sikap', 'prestasi', 'konseling', 'kesehatan', 'lainnya'])
                  ->default('konseling');
            $table->string('title', 200);
            $table->longText('content');
            $table->date('happened_at');
            $table->boolean('is_private')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_notes');
    }
};
