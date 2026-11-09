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
        Schema::create('foto_galeris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_galeri_id')->constrained('album_galeris')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('teks_alternatif')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['album_galeri_id', 'urutan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto_galeris');
    }
};
