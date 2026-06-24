<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capaian_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('kode')->nullable();            // misal CP.1, CP.2
            $table->string('elemen')->nullable();          // pengetahuan / keterampilan / sikap
            $table->text('deskripsi');                     // narasi capaian
            $table->text('alur_tujuan_pembelajaran')->nullable(); // ATP
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        Schema::create('tujuan_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capaian_pembelajaran_id')->constrained('capaian_pembelajaran')->cascadeOnDelete();
            $table->string('kode')->nullable();            // misal TP.1.1
            $table->text('deskripsi');
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tujuan_pembelajaran');
        Schema::dropIfExists('capaian_pembelajaran');
    }
};
