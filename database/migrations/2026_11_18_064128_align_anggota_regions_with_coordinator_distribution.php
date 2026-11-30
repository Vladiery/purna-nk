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
            ->whereNotNull('wilayah')
            ->orderBy('id')
            ->chunkById(200, function ($anggotaBatch): void {
                foreach ($anggotaBatch as $anggota) {
                    $wilayahBaru = WilayahAnggota::normalize($anggota->wilayah, $anggota->alamat);

                    if ($wilayahBaru === null) {
                        $wilayahNormal = strtolower($anggota->wilayah);

                        if (str_contains($wilayahNormal, 'sumatra bag') || str_contains($wilayahNormal, 'sumatera bag')) {
                            $wilayahBaru = WilayahAnggota::OPTIONS[0];
                        } elseif (str_contains($wilayahNormal, 'kalimantan') && str_contains($wilayahNormal, 'sulawesi')) {
                            $wilayahBaru = WilayahAnggota::OPTIONS[3];
                        } elseif (str_contains($wilayahNormal, 'jawa timur') && (str_contains($wilayahNormal, 'bali') || str_contains($wilayahNormal, 'nusa'))) {
                            $wilayahBaru = WilayahAnggota::OPTIONS[4];
                        }
                    }

                    if ($wilayahBaru !== null && $wilayahBaru !== $anggota->wilayah) {
                        DB::table('anggotas')->where('id', $anggota->id)->update(['wilayah' => $wilayahBaru]);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $mapping = [
            WilayahAnggota::OPTIONS[0] => 'Wilayah V: Sumatra Bagian Utara & Selatan',
            WilayahAnggota::OPTIONS[1] => 'Wilayah V: Sumatra Bagian Utara & Selatan',
            WilayahAnggota::OPTIONS[2] => 'Wilayah I: DKI Jakarta & Banten',
            WilayahAnggota::OPTIONS[3] => 'Wilayah III: Jawa Tengah & DIY',
            WilayahAnggota::OPTIONS[4] => 'Wilayah IV: Jawa Timur & Bali-Nusa',
            WilayahAnggota::OPTIONS[5] => 'Wilayah IV: Jawa Timur & Bali-Nusa',
            WilayahAnggota::OPTIONS[6] => 'Wilayah VII: Maluku & Papua',
        ];

        foreach ($mapping as $wilayahBaru => $wilayahLama) {
            DB::table('anggotas')->where('wilayah', $wilayahBaru)->update(['wilayah' => $wilayahLama]);
        }
    }
};
