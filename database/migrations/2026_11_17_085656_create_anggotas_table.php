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
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_anggota', 50)->unique();
            $table->string('nama', 255);
            $table->string('wilayah', 100)->index();
            $table->string('telepon', 50)->nullable();
            $table->string('status', 20)->default('aktif')->index();
            $table->boolean('tampil_di_situs')->default(false)->index();
            $table->date('tanggal_bergabung')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
