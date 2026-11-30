<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumens', function (Blueprint $table): void {
            $table->string('nomor_dokumen')->nullable();
            $table->date('berlaku_sampai')->nullable();
            $table->unsignedInteger('jumlah_unduhan')->default(0);
            $table->boolean('ditampilkan')->default(true);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('dokumens', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['nomor_dokumen', 'berlaku_sampai', 'jumlah_unduhan', 'ditampilkan']);
        });
    }
};
