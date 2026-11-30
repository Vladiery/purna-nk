<?php

use App\Support\WilayahAnggota;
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
            $table->string('wilayah', 100)->nullable()->index()->after('nomor_anggota');
        });

        DB::table('anggotas')
            ->select(['id', 'alamat'])
            ->orderBy('id')
            ->get()
            ->each(function (object $anggota): void {
                $wilayah = WilayahAnggota::normalize($anggota->alamat);

                if ($wilayah !== null) {
                    DB::table('anggotas')
                        ->where('id', $anggota->id)
                        ->update(['wilayah' => $wilayah]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropIndex(['wilayah']);
            $table->dropColumn('wilayah');
        });
    }
};
