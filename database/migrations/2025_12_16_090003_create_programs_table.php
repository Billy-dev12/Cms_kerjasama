<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('featured_image')->nullable(); // Gambar Program
            $table->longText('description')->nullable(); // Konten Utama (Paragraf)
            $table->json('benefits')->nullable(); // Poin-Poin Manfaat (JSON)
            $table->json('flow')->nullable(); // Alur Program (JSON)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
