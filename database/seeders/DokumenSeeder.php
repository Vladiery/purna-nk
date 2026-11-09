<?php

namespace Database\Seeders;

use App\Models\Dokumen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class DokumenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dokumenContoh = [
            [
                'judul' => 'AD/ART Paguyuban Purna Nindya Karya (Contoh)',
                'slug' => 'ad-art-paguyuban-contoh',
                'kategori' => 'Dasar hukum',
                'deskripsi' => 'Contoh dokumen dasar hukum untuk demonstrasi fitur unduh.',
                'nama_file' => 'ad-art-paguyuban-contoh.pdf',
            ],
            [
                'judul' => 'SK Kepengurusan Periode 2024-2027 (Dummy)',
                'slug' => 'sk-kepengurusan-contoh',
                'kategori' => 'Laporan',
                'deskripsi' => 'Contoh berkas kepengurusan; bukan surat keputusan resmi.',
                'nama_file' => 'sk-kepengurusan-contoh.pdf',
            ],
            [
                'judul' => 'Formulir Pendaftaran Anggota (Contoh)',
                'slug' => 'formulir-pendaftaran-anggota-contoh',
                'kategori' => 'Formulir',
                'deskripsi' => 'Contoh formulir kosong untuk demonstrasi fitur unduh.',
                'nama_file' => 'formulir-pendaftaran-anggota-contoh.pdf',
            ],
        ];

        foreach ($dokumenContoh as $urutan => $dokumen) {
            $path = public_path('dokumen/'.$dokumen['nama_file']);

            if (! is_file($path)) {
                throw new RuntimeException("Berkas dummy tidak ditemukan: {$path}");
            }

            Dokumen::updateOrCreate(
                ['slug' => $dokumen['slug']],
                [
                    ...$dokumen,
                    'format_file' => 'PDF',
                    'ukuran_file' => filesize($path),
                    'tanggal_dokumen' => Carbon::now()->subDays($urutan)->toDateString(),
                ],
            );
        }
    }
}
