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
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            // Relasi ke Album Galeri
            $table->foreignId('gallery_id')->constrained()->onDelete('cascade');
            $table->string('path'); // Path file foto
            $table->string('caption')->nullable();
            $table->integer('sort')->nullable(); // Opsional: Judul/Keterangan Foto
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
