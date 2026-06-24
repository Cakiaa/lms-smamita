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
        Schema::create('supervision_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supervision_id')->constrained()->cascadeOnDelete();
            $table->string('aspect_key', 50);   // matches Supervision::$aspects key
            $table->unsignedTinyInteger('score')->default(0); // 0-100
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supervision_items');
    }
};
