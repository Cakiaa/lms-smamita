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
        Schema::create('supervisions', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year', 10);        // e.g. "2025/2026"
            $table->tinyInteger('semester');             // 1 or 2
            $table->foreignId('supervised_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->cascadeOnDelete();
            $table->date('supervisi_date');
            $table->enum('status', ['draft', 'submitted'])->default('draft');
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->text('overall_notes')->nullable();
            $table->timestamps();

            $table->unique(['academic_year', 'semester', 'supervised_id'], 'unique_supervision');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supervisions');
    }
};
