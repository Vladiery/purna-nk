<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\AlbumGaleri;
use App\Models\Berita;
use App\Models\Dokumen;
use Inertia\Inertia;

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('login.store');

Route::get('/', function () {
    return Inertia::render('Beranda', [
        'berita' => Berita::query()
            ->where('status', 'terbit')
            ->orderByDesc('diterbitkan_pada')
            ->limit(3)
            ->get([
                'id',
                'judul',
                'slug',
                'kategori',
                'ringkasan',
                'gambar',
                'lokasi',
                'nama_penulis',
                'jabatan_penulis',
                'inisial_penulis',
                'menit_baca',
                'diterbitkan_pada',
            ]),
    ]);
})->name('home');

Route::get('/tentang-kami', function () {
    return Inertia::render('TentangKami');
})->name('about');

Route::get('/berita', function () {
    return Inertia::render('Berita', [
        'berita' => Berita::query()
            ->where('status', 'terbit')
            ->whereNotNull('diterbitkan_pada')
            ->orderByDesc('unggulan')
            ->orderByDesc('diterbitkan_pada')
            ->get([
                'id',
                'judul',
                'slug',
                'kategori',
                'ringkasan',
                'isi',
                'gambar',
                'lokasi',
                'nama_penulis',
                'jabatan_penulis',
                'menit_baca',
                'diterbitkan_pada',
            ]),
    ]);
})->name('berita.index');

Route::get('/berita/{slug}', function (string $slug) {
    $berita = Berita::query()
        ->where('status', 'terbit')
        ->where('slug', $slug)
        ->firstOrFail();

    $kolomBerita = [
        'id',
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'gambar',
        'lokasi',
        'nama_penulis',
        'jabatan_penulis',
        'inisial_penulis',
        'menit_baca',
        'unggulan',
        'diterbitkan_pada',
    ];

    return Inertia::render('DetailBerita', [
        'berita' => $berita->only($kolomBerita),
        'beritaTerbaru' => Berita::query()
            ->where('status', 'terbit')
            ->where('id', '!=', $berita->id)
            ->orderByDesc('diterbitkan_pada')
            ->limit(3)
            ->get($kolomBerita),
        'kategoriBerita' => Berita::query()
            ->where('status', 'terbit')
            ->select('kategori')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get(),
        'beritaSebelumnya' => Berita::query()
            ->where('status', 'terbit')
            ->where('diterbitkan_pada', '<', $berita->diterbitkan_pada)
            ->orderByDesc('diterbitkan_pada')
            ->first(['judul', 'slug']),
    ]);
})->name('berita.show');

Route::get('/galeri', function () {
    return Inertia::render('Galeri', [
        'album' => AlbumGaleri::query()
            ->withCount('fotos')
            ->orderByDesc('tanggal_album')
            ->get([
                'id',
                'judul',
                'slug',
                'kategori',
                'tanggal_album',
                'lokasi',
                'sampul',
            ]),
    ]);
})->name('galeri.index');

Route::get('/kontak', function () {
    return Inertia::render('Kontak');
})->name('kontak.index');

Route::get('/informasi', function () {
    return Inertia::render('Informasi', [
        'dokumen' => Dokumen::query()
            ->orderByDesc('tanggal_dokumen')
            ->get([
                'id',
                'judul',
                'kategori',
                'deskripsi',
                'format_file',
                'ukuran_file',
                'tanggal_dokumen',
            ]),
    ]);
})->name('informasi.index');

Route::get('/informasi/dokumen/{dokumen}/unduh', function (Dokumen $dokumen) {
    $path = public_path('dokumen/'.basename($dokumen->nama_file));

    abort_unless(is_file($path), 404);

    return response()->download($path, $dokumen->nama_file);
})->name('informasi.dokumen.unduh');
