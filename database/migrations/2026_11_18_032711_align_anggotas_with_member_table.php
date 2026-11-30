<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->string('alamat', 255)->nullable()->after('nama');
        });

        DB::table('anggotas')->update([
            'alamat' => DB::raw("COALESCE(NULLIF(domisili, ''), wilayah)"),
        ]);

        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropIndex(['wilayah']);
            $table->dropColumn(['domisili', 'wilayah', 'tanggal_bergabung']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->string('wilayah', 100)->nullable()->index()->after('nama');
            $table->string('domisili', 120)->nullable()->after('wilayah');
            $table->date('tanggal_bergabung')->nullable();
        });

        DB::table('anggotas')->update([
            'wilayah' => DB::raw('alamat'),
            'domisili' => DB::raw('alamat'),
        ]);

        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropColumn('alamat');
        });
    }
};
