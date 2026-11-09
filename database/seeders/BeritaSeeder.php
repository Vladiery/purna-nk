<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Portal Informasi Paguyuban Purna Nindya Karya',
                'slug' => 'portal-informasi-paguyuban-purna-nindya-karya',
                'kategori' => 'INFORMASI PAGUYUBAN',
                'ringkasan' => 'Portal ini menjadi tempat untuk mengikuti informasi, program, dan kabar terbaru Paguyuban Purna Nindya Karya.',
                'isi' => 'Selamat datang di portal informasi Paguyuban Purna Nindya Karya. Melalui portal ini, anggota dapat mengikuti informasi organisasi, program, dan kabar terbaru. Informasi akan diperbarui oleh sekretariat secara berkala.',
                'menit_baca' => 2,
            ],
            [
                'judul' => 'Mari Memperbarui Data Keanggotaan',
                'slug' => 'mari-memperbarui-data-keanggotaan',
                'kategori' => 'LAYANAN ANGGOTA',
                'ringkasan' => 'Data anggota yang mutakhir membantu sekretariat menyampaikan informasi dan menjaga komunikasi antaranggota.',
                'isi' => 'Anggota dapat memastikan informasi kontak dan domisili tetap terbaru. Jika ada perubahan data, silakan sampaikan kepada sekretariat Paguyuban Purna Nindya Karya melalui kanal kontak resmi agar komunikasi dan penyampaian informasi berjalan lancar.',
                'menit_baca' => 2,
            ],
            [
                'judul' => 'Menjaga Silaturahmi dan Kepedulian Antaranggota',
                'slug' => 'menjaga-silaturahmi-dan-kepedulian-antaranggota',
                'kategori' => 'KEBERSAMAAN',
                'ringkasan' => 'Semangat kebersamaan tumbuh melalui komunikasi, silaturahmi, dan kepedulian kepada sesama anggota.',
                'isi' => 'Paguyuban menjadi ruang untuk menjaga hubungan baik dan saling mendukung. Mari terus merawat silaturahmi, berbagi kabar, dan menunjukkan kepedulian kepada rekan-rekan purnatugas serta keluarga besar Paguyuban Purna Nindya Karya.',
                'menit_baca' => 2,
            ],
        ];

        foreach ($items as $urutan => $item) {
            Berita::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    ...$item,
                    'nama_penulis' => 'Sekretariat Pusat',
                    'jabatan_penulis' => 'Admin Hubungan Anggota',
                    'inisial_penulis' => 'SP',
                    'unggulan' => true,
                    'status' => 'terbit',
                    'diterbitkan_pada' => Carbon::now()->subDays($urutan),
                ],
            );
        }
    }
}
