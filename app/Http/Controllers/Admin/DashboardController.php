<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\AktivitasAdmin;
use App\Models\AlbumGaleri;
use App\Models\Anggota;
use App\Models\Berita;
use App\Models\Dokumen;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController
{
    public function __invoke(): Response
    {
        return Inertia::render('Admin/Beranda', [
            'ringkasan' => [
                'jumlahAnggota' => Anggota::query()->where('status', 'aktif')->count(),
                'jumlahDokumen' => Dokumen::query()->count(),
                'jumlahBeritaDraf' => Berita::query()->where('status', 'draft')->count(),
                'jumlahAlbum' => AlbumGaleri::query()->count(),
                'jumlahBeritaTerbit' => Berita::query()->where('status', 'terbit')->count(),
            ],
            'beritaTerbaru' => Berita::query()
                ->latest('updated_at')
                ->limit(4)
                ->get(['id', 'judul', 'kategori', 'lokasi', 'status', 'updated_at']),
            'aktivitasTerakhir' => AktivitasAdmin::query()
                ->with('pengguna:id,name')
                ->latest()
                ->limit(5)
                ->get(['id', 'user_id', 'aksi', 'target', 'created_at']),
        ]);
    }
}
