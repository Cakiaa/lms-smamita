<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->nullable()->constrained()->nullOnDelete(); // paket soal
            $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('token', 20)->nullable();   // token ujian
            $table->timestamp('scheduled_at')->nullable();
            $table->unsignedInteger('duration_minutes')->default(90);
            $table->boolean('require_camera')->default(false);   // kamera monitoring
            $table->boolean('detect_tab_switch')->default(true); // deteksi pindah tab
            $table->boolean('block_copy_paste')->default(true);  // deteksi copy paste
            $table->unsignedInteger('screenshot_interval')->default(0); // detik, 0=off
            $table->enum('status', ['scheduled', 'ongoing', 'finished'])->default('scheduled');
            $table->timestamps();
        });

        // Pengawas ujian
        Schema::create('exam_proctor', function (Blueprint $table) {
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['exam_id', 'user_id']);
        });

        // Sesi peserta ujian
        Schema::create('exam_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quiz_attempt_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['not_started', 'ongoing', 'submitted', 'flagged'])->default('not_started');
            $table->unsignedInteger('tab_switch_count')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'user_id']);
        });

        // Log proctoring (rekam aktivitas, screenshot, snapshot kamera)
        Schema::create('exam_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_session_id')->constrained()->cascadeOnDelete();
            $table->enum('event', ['tab_switch', 'copy', 'paste', 'screenshot', 'camera', 'blur', 'fullscreen_exit']);
            $table->string('snapshot_path')->nullable(); // path screenshot/kamera
            $table->json('meta')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_logs');
        Schema::dropIfExists('exam_sessions');
        Schema::dropIfExists('exam_proctor');
        Schema::dropIfExists('exams');
    }
};
