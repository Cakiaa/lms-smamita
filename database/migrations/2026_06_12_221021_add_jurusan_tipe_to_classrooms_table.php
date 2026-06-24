<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->string('jurusan')->nullable()->after('academic_year');
            $table->enum('tipe_kelas', ['aktif', 'arsip'])->default('aktif')->after('jurusan');
        });
    }

    public function down(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropColumn(['jurusan', 'tipe_kelas']);
        });
    }
};
