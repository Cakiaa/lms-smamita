<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();
            $table->date('tanggal');
            $table->unsignedTinyInteger('jam_pelajaran')->default(2);   // jumlah JP
            $table->string('topik_materi');
            $table->json('cp_ids')->nullable();                          // id[] dari capaian_pembelajaran
            $table->text('kegiatan_pendahuluan')->nullable();
            $table->text('kegiatan_inti')->nullable();
            $table->text('kegiatan_penutup')->nullable();
            $table->text('catatan_refleksi')->nullable();
            $table->unsignedSmallInteger('hadir')->default(0);
            $table->unsignedSmallInteger('tidak_hadir')->default(0);
            $table->enum('status', ['draft', 'submitted'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_journals');
    }
};
