<?php

use App\Support\WilayahAnggota;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('anggotas')
            ->select(['id', 'wilayah'])
            ->orderBy('id')
            ->get()
            ->each(function (object $anggota): void {
                $wilayah = WilayahAnggota::normalize($anggota->wilayah);

                if ($wilayah !== null && $wilayah !== $anggota->wilayah) {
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
        $wilayahKeKorwil = [
            'Wilayah 1' => 'Korwil I: DKI Jakarta & Banten',
            'Wilayah 2' => 'Korwil II: Jawa Barat',
            'Wilayah 3' => 'Korwil III: Jawa Tengah & DIY',
            'Wilayah 4' => 'Korwil IV: Jawa Timur & Bali-Nusa',
            'Wilayah 5' => 'Korwil V: Sumatra Bagian Utara & Selatan',
            'Wilayah 6' => 'Korwil VI: Kalimantan & Sulawesi',
            'Wilayah 7' => 'Korwil VII: Maluku & Papua',
        ];

        foreach ($wilayahKeKorwil as $wilayah => $korwil) {
            DB::table('anggotas')->where('wilayah', $wilayah)->update(['wilayah' => $korwil]);
        }
    }
};
