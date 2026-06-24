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
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->enum('category', ['akademik','olahraga','seni','iptek','keagamaan','lainnya'])->default('akademik');
            $table->enum('level', ['sekolah','kecamatan','kabupaten','provinsi','nasional','internasional'])->default('sekolah');
            $table->string('title', 200);
            $table->string('peringkat', 50)->nullable();   // Juara 1, Finalis, dll.
            $table->string('organizer', 150)->nullable();  // Penyelenggara
            $table->date('event_date');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
