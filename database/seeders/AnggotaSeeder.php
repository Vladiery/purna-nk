<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;
use RuntimeException;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('AnggotaSeeder hanya boleh dijalankan di lingkungan non-production.');
        }

        Anggota::query()->truncate();

        $anggotaUtama = [
            [
                'nomor_anggota' => 'A-0012',
                'wilayah' => 'Wilayah III: DKI - Banten - Jabar',
                'nama' => 'Hartono Wijaya',
                'alamat' => 'Jabodetabek',
                'telepon' => '0812-4412-3421',
                'status' => 'aktif',
                'tampil_di_situs' => true,
            ],
            [
                'nomor_anggota' => 'A-0027',
                'wilayah' => 'Wilayah III: DKI - Banten - Jabar',
                'nama' => 'Siti Rahayu',
                'alamat' => 'Jawa Barat',
                'telepon' => '0813-8821-9087',
                'status' => 'aktif',
                'tampil_di_situs' => true,
            ],
            [
                'nomor_anggota' => 'A-0041',
                'wilayah' => 'Wilayah IV: Jateng - DIY - Kalimantan',
                'nama' => 'Agus Prasetyo',
                'alamat' => 'Jawa Tengah',
                'telepon' => '0857-3312-1156',
                'status' => 'aktif',
                'tampil_di_situs' => false,
            ],
            [
                'nomor_anggota' => 'A-0063',
                'wilayah' => 'Wilayah III: DKI - Banten - Jabar',
                'nama' => 'Eko Nugroho',
                'alamat' => 'Jabodetabek',
                'telepon' => '0878-5521-2209',
                'status' => 'nonaktif',
                'tampil_di_situs' => false,
            ],
            [
                'nomor_anggota' => 'A-0094',
                'wilayah' => 'Wilayah III: DKI - Banten - Jabar',
                'nama' => 'Darmawan Saleh',
                'alamat' => 'Jabodetabek',
                'telepon' => null,
                'status' => 'wafat',
                'tampil_di_situs' => false,
            ],
        ];

        foreach ($anggotaUtama as $data) {
            Anggota::query()->create($data);
        }
    }
}
