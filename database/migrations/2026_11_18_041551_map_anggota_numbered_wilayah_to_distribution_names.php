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
        foreach (WilayahAnggota::OPTIONS as $index => $wilayah) {
            if ($wilayah === 'Pusat') {
                continue;
            }

            DB::table('anggotas')
                ->where('wilayah', 'Wilayah '.($index + 1))
                ->update(['wilayah' => $wilayah]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (WilayahAnggota::OPTIONS as $index => $wilayah) {
            if ($wilayah === 'Pusat') {
                continue;
            }

            DB::table('anggotas')
                ->where('wilayah', $wilayah)
                ->update(['wilayah' => 'Wilayah '.($index + 1)]);
        }
    }
};
