<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $mapping = [
            'Korwil I: DKI Jakarta & Banten' => 'Wilayah I: DKI Jakarta & Banten',
            'Korwil II: Jawa Barat' => 'Wilayah II: Jawa Barat',
            'Korwil III: Jawa Tengah & DIY' => 'Wilayah III: Jawa Tengah & DIY',
            'Korwil IV: Jawa Timur & Bali-Nusa' => 'Wilayah IV: Jawa Timur & Bali-Nusa',
            'Korwil V: Sumatra Bagian Utara & Selatan' => 'Wilayah V: Sumatra Bagian Utara & Selatan',
            'Korwil VI: Kalimantan & Sulawesi' => 'Wilayah VI: Kalimantan & Sulawesi',
            'Korwil VII: Maluku & Papua' => 'Wilayah VII: Maluku & Papua',
        ];

        foreach ($mapping as $labelLama => $labelBaru) {
            DB::table('anggotas')->where('wilayah', $labelLama)->update(['wilayah' => $labelBaru]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $mapping = [
            'Wilayah I: DKI Jakarta & Banten' => 'Korwil I: DKI Jakarta & Banten',
            'Wilayah II: Jawa Barat' => 'Korwil II: Jawa Barat',
            'Wilayah III: Jawa Tengah & DIY' => 'Korwil III: Jawa Tengah & DIY',
            'Wilayah IV: Jawa Timur & Bali-Nusa' => 'Korwil IV: Jawa Timur & Bali-Nusa',
            'Wilayah V: Sumatra Bagian Utara & Selatan' => 'Korwil V: Sumatra Bagian Utara & Selatan',
            'Wilayah VI: Kalimantan & Sulawesi' => 'Korwil VI: Kalimantan & Sulawesi',
            'Wilayah VII: Maluku & Papua' => 'Korwil VII: Maluku & Papua',
        ];

        foreach ($mapping as $labelBaru => $labelLama) {
            DB::table('anggotas')->where('wilayah', $labelBaru)->update(['wilayah' => $labelLama]);
        }
    }
};
