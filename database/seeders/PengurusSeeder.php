<?php

namespace Database\Seeders;

use App\Models\Pengurus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PengurusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [];
        $urutan = 1;
        $tambah = function (string $kelompok, string $nama, string $jabatan, ?string $wilayah = null, ?string $bidang = null) use (&$data, &$urutan): void {
            $inisial = Str::of($nama)
                ->explode(' ')
                ->map(fn (string $bagian): string => mb_strtoupper(mb_substr(preg_replace('/[^\pL\pN]/u', '', $bagian), 0, 1)))
                ->filter()
                ->take(2)
                ->implode('');

            $data[] = [
                'nama' => $nama,
                'inisial' => $inisial,
                'kelompok' => $kelompok,
                'jabatan' => $jabatan,
                'wilayah' => $wilayah,
                'bidang' => $bidang,
                'periode' => '2024-2027',
                'urutan' => $urutan++,
                'ditampilkan' => true,
            ];
        };

        $tambah('inti', 'Haedar A. Karim', 'Ketua');
        $tambah('inti', 'Bambang Sardjono', 'Wakil Ketua');

        foreach (['sekretaris' => ['Harry Dwi Husodo', 'Hernawan Chandra'], 'bendahara' => ['Maimunah Wahab', 'Puji Setyastuti'], 'staf_khusus' => ['Hari Nuredhi', 'Didik Herdianto', 'Imam Sugianto']] as $kelompok => $anggota) {
            $jabatan = Pengurus::KELOMPOK[$kelompok];

            foreach ($anggota as $nama) {
                $tambah($kelompok, $nama, $jabatan);
            }
        }

        foreach ([
            ['Alex Hendra', 'Sumatera Bag. Utara'],
            ['Fatoni Heri', 'Sumatera Bag. Selatan'],
            ['Putu Prapanca Widiasa', 'DKI - Banten - Jabar'],
            ['Iwan Sudrajad', 'Jateng - DIY - Kalimantan'],
            ['Moh. Maksum', 'Jawa Timur'],
            ['Abdurahman', 'Bali - Nusra'],
            ['Mustafa Kamal', 'Sulawesi - Maluku - Papua'],
        ] as [$nama, $wilayah]) {
            $tambah('koordinator_wilayah', $nama, 'Koordinator', $wilayah);
        }

        foreach ([
            ['Bidang keanggotaan', 'Titot Hendrito Hendro', ['M. Kamil Bambang Sutrisno', 'M. Sopan']],
            ['VIII. Bidang Kesejahteraan & Sosial', 'Firdaus', ['Tati Supriati', 'Iqn Surjandono', 'Agus Ontowiryo']],
            ['IX. General Affair', 'Nuri Damayanti', []],
        ] as [$bidang, $koordinator, $anggota]) {
            $tambah('bidang', $koordinator, 'Koordinator bidang', bidang: $bidang);

            foreach ($anggota as $nama) {
                $tambah('bidang', $nama, 'Anggota bidang', bidang: $bidang);
            }
        }

        foreach ([
            'dewan_penasihat' => [
                'Moch. Soejoethi', 'Robert Mulyono', 'Kiming Marsono', 'I Gusti Ngurah Putra',
                'Indradjaja Manopol', 'Didiek Subandono', 'Santoso Hardjendro', 'Bambang Setyo Utomo',
                'Moch. Subagyo IN', 'Sugeng Santoso', 'Erijanto', 'Edy Sularso', 'Danny Koestanto', 'T. Muhyil Rgina',
            ],
            'dewan_pembina' => [
                'Moegiarso', 'Purwaningsih Nugroho', 'Mulyo Suwiryo', 'Herlan Sutrisno', 'Sri Haryanto',
                'Firmansyah', 'Arif Putranto', 'Eduard Rixson Batubara', 'Yusarwanto', 'Hidayat Wahyudi',
            ],
        ] as $kelompok => $anggota) {
            foreach ($anggota as $nama) {
                $tambah($kelompok, $nama, Pengurus::KELOMPOK[$kelompok]);
            }
        }

        foreach ($data as $pengurus) {
            Pengurus::query()->firstOrCreate(
                ['kelompok' => $pengurus['kelompok'], 'nama' => $pengurus['nama']],
                $pengurus,
            );
        }
    }
}
