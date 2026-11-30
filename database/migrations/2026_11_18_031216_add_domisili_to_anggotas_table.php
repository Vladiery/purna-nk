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
            $table->string('domisili', 120)->nullable()->after('wilayah');
        });

        $pemetaanWilayah = [
            'Jabodetabek' => 'Korwil I: DKI Jakarta & Banten',
            'DKI Jakarta & Banten' => 'Korwil I: DKI Jakarta & Banten',
            'Jawa Barat' => 'Korwil II: Jawa Barat',
            'Jawa Tengah' => 'Korwil III: Jawa Tengah & DIY',
            'Jawa Tengah & DIY' => 'Korwil III: Jawa Tengah & DIY',
            'Jawa Timur' => 'Korwil IV: Jawa Timur & Bali-Nusa',
            'Bali & Nusa Tenggara' => 'Korwil IV: Jawa Timur & Bali-Nusa',
            'Sumatera' => 'Korwil V: Sumatra Bagian Utara & Selatan',
            'Sumatra' => 'Korwil V: Sumatra Bagian Utara & Selatan',
            'Kalimantan' => 'Korwil VI: Kalimantan & Sulawesi',
            'Sulawesi' => 'Korwil VI: Kalimantan & Sulawesi',
            'Maluku' => 'Korwil VII: Maluku & Papua',
            'Papua' => 'Korwil VII: Maluku & Papua',
        ];

        foreach ($pemetaanWilayah as $wilayahLama => $korwil) {
            DB::table('anggotas')
                ->where('wilayah', $wilayahLama)
                ->update([
                    'domisili' => DB::raw("COALESCE(domisili, '{$wilayahLama}')"),
                    'wilayah' => $korwil,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('anggotas')
            ->whereNotNull('domisili')
            ->update(['wilayah' => DB::raw('domisili')]);

        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropColumn('domisili');
        });
    }
};
