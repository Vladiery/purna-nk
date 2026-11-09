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
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori');
            $table->text('deskripsi')->nullable();
            $table->string('nama_file')->unique();
            $table->string('format_file', 12)->default('PDF');
            $table->unsignedBigInteger('ukuran_file');
            $table->date('tanggal_dokumen');
            $table->timestamps();

            $table->index(['kategori', 'tanggal_dokumen']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};
