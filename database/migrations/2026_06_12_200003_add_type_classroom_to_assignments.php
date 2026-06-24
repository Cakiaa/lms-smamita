<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->foreignId('classroom_id')->nullable()->after('course_id')->constrained()->nullOnDelete();
            $table->enum('type', ['tugas', 'lkpd', 'ujian_harian'])->default('tugas')->after('title');
            $table->unsignedTinyInteger('durasi_menit')->nullable()->after('max_score'); // khusus ujian_harian
        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['classroom_id']);
            $table->dropColumn(['classroom_id', 'type', 'durasi_menit']);
        });
    }
};
