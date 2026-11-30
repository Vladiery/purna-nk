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
        Schema::create('pengurus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('inisial', 10);
            $table->string('kelompok', 40)->index();
            $table->string('jabatan', 120);
            $table->string('wilayah', 160)->nullable();
            $table->string('bidang', 160)->nullable();
            $table->string('periode', 20)->default('2024-2027');
            $table->foreignId('anggota_id')->nullable()->constrained('anggotas')->nullOnDelete();
            $table->string('foto')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('ditampilkan')->default(true);
            $table->timestamps();
            $table->unique(['kelompok', 'nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengurus');
    }
};
