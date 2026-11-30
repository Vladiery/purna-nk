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
            ->select(['id', 'wilayah', 'domisili'])
            ->orderBy('id')
            ->get()
            ->each(function (object $anggota): void {
                $wilayah = WilayahAnggota::normalize($anggota->domisili)
                    ?? WilayahAnggota::normalize($anggota->wilayah);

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
            'Jabodetabek' => 'Korwil I: DKI Jakarta & Banten',
            'Jawa Barat' => 'Korwil II: Jawa Barat',
            'Jawa Tengah' => 'Korwil III: Jawa Tengah & DIY',
            'Jawa Timur' => 'Korwil IV: Jawa Timur & Bali-Nusa',
            'Sumatera' => 'Korwil V: Sumatra Bagian Utara & Selatan',
            'Kalimantan' => 'Korwil VI: Kalimantan & Sulawesi',
            'Sulawesi' => 'Korwil VI: Kalimantan & Sulawesi',
            'Bali & Nusa Tenggara' => 'Korwil IV: Jawa Timur & Bali-Nusa',
            'Maluku' => 'Korwil VII: Maluku & Papua',
            'Papua' => 'Korwil VII: Maluku & Papua',
            'DIY' => 'Korwil III: Jawa Tengah & DIY',
        ];

        foreach ($wilayahKeKorwil as $wilayah => $korwil) {
            DB::table('anggotas')->where('wilayah', $wilayah)->update(['wilayah' => $korwil]);
        }
    }
};
