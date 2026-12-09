<?php

use App\Http\Controllers\Admin\AktivitasAdminController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\AnggotaImporController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DokumenController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PengaturanAkunController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenggunaPanelController;
use App\Http\Controllers\Admin\PengurusController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\AlbumGaleri;
use App\Models\Anggota;
use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Pengurus;
use App\Models\User;
use App\Services\LayananBerkas;
use App\Support\IzinPanel;
use App\Support\WilayahAnggota;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('login.store');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

$peranPengelolaAnggota = implode('|', [
    User::ROLE_ADMIN,
    IzinPanel::KELOLA_ANGGOTA,
    IzinPanel::KELOLA_ANGGOTA_WILAYAH,
]);

Route::middleware(['auth', 'panel.access'])->prefix('admin')->name('admin.')->group(function () use ($peranPengelolaAnggota) {
    Route::get('/', DashboardController::class)->middleware('role:admin|pengelola')->name('dashboard');

    // Konten: Berita, Galeri, Dokumen (Admin & Pengelola)
    Route::middleware('permission:'.IzinPanel::KELOLA_BERITA)->group(function () {
        Route::delete('berita/batch', [BeritaController::class, 'destroyBatch'])->name('berita.batch-destroy');
        Route::resource('berita', BeritaController::class)->except(['show'])->parameters(['berita' => 'berita']);
    });

    Route::middleware('permission:'.IzinPanel::KELOLA_DOKUMEN)->group(function () {
        Route::delete('dokumen/batch', [DokumenController::class, 'destroyBatch'])->name('dokumen.batch-destroy');
        Route::patch('dokumen/{dokumen}/visibility', [DokumenController::class, 'updateVisibility'])->name('dokumen.visibility');
        Route::resource('dokumen', DokumenController::class)->except(['show'])->parameters(['dokumen' => 'dokumen']);
    });

    Route::middleware('permission:'.IzinPanel::KELOLA_GALERI)->group(function () {
        Route::delete('galeri/{galeri}/foto/{foto}', [GaleriController::class, 'destroyFoto'])->name('galeri.foto.destroy');
        Route::resource('galeri', GaleriController::class)->except(['show'])->parameters(['galeri' => 'galeri']);
    });

    // Organisasi: Anggota (Admin)
    Route::middleware('role_or_permission:'.$peranPengelolaAnggota)->group(function () {
        Route::get('anggota/unduh-templat', [AnggotaImporController::class, 'downloadTemplate'])->name('anggota.unduh-templat');
        Route::get('anggota/unduh-templat-csv', [AnggotaImporController::class, 'downloadCsvTemplate'])->name('anggota.unduh-templat-csv');
        Route::get('anggota/ekspor', [AnggotaImporController::class, 'export'])->name('anggota.ekspor');
        Route::get('anggota/ekspor-csv', [AnggotaImporController::class, 'exportCsv'])->name('anggota.ekspor-csv');
        Route::post('anggota/pratinjau-impor', [AnggotaImporController::class, 'previewImport'])->name('anggota.pratinjau-impor');
        Route::post('anggota/impor', [AnggotaImporController::class, 'import'])->name('anggota.impor');
        Route::delete('anggota/batch', [AnggotaController::class, 'destroyBatch'])->name('anggota.batch-destroy');
        Route::patch('anggota/{anggota}/toggle-di-situs', [AnggotaController::class, 'toggleDiSitus'])->name('anggota.toggle-di-situs');
        Route::resource('anggota', AnggotaController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['anggota' => 'anggota']);
    });

    // Organisasi: Pengurus (Admin)
    Route::middleware('permission:'.IzinPanel::KELOLA_PENGURUS)->group(function () {
        Route::resource('pengurus', PengurusController::class)->except(['show'])->parameters(['pengurus' => 'pengurus']);
    });

    // Akun pribadi: semua pengguna panel (termasuk pengelola) dapat mengganti kata sandinya sendiri.
    Route::get('pengaturan/akun', [PengaturanAkunController::class, 'edit'])->name('pengaturan.akun.edit');
    Route::put('pengaturan/akun', [PengaturanAkunController::class, 'update'])->name('pengaturan.akun.update');

    // Pengaturan & Pengguna Panel (Admin)
    Route::middleware('permission:'.IzinPanel::KELOLA_PENGATURAN)->group(function () {
        Route::get('aktivitas', [AktivitasAdminController::class, 'index'])->name('aktivitas.index');
        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('pengaturan/hero-beranda', [PengaturanController::class, 'updateHero'])->name('pengaturan.hero-beranda.update');
        Route::put('pengaturan/kontak', [PengaturanController::class, 'updateContact'])->name('pengaturan.kontak.update');
        Route::resource('pengguna', PenggunaPanelController::class)
            ->only(['create', 'store', 'update', 'destroy'])
            ->parameters(['pengguna' => 'user']);
        Route::patch('pengguna/{user}/status', [PenggunaPanelController::class, 'toggleActive'])->name('pengguna.status');
        Route::post('pengguna/{user}/reset-password', [PenggunaPanelController::class, 'resetPassword'])->name('pengguna.reset-password');
    });
});

Route::get('/', function () {
    $waktuSekarang = now();
    $sebaranAnggota = Anggota::query()
        ->where('status', 'aktif')
        ->where('tampil_di_situs', true)
        ->selectRaw('wilayah, COUNT(*) as jumlah')
        ->groupBy('wilayah')
        ->pluck('jumlah', 'wilayah');

    $jumlahAnggotaPublik = (int) $sebaranAnggota->sum();

    return Inertia::render('Beranda', [
        'sebaranAnggota' => [
            'total' => $jumlahAnggotaPublik,
            'wilayahAktif' => $sebaranAnggota->filter(fn ($jumlah, $wilayah) => in_array($wilayah, WilayahAnggota::OPTIONS, true) && $jumlah > 0)->count(),
            'jumlahPerWilayah' => $sebaranAnggota,
        ],
        'berita' => Berita::query()
            ->where('status', 'terbit')
            ->orderByRaw("CASE WHEN LOWER(kategori) LIKE '%duka%' AND diterbitkan_pada >= ? AND diterbitkan_pada <= ? THEN 0 ELSE 1 END", [$waktuSekarang->copy()->subDays(7), $waktuSekarang])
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
    $jumlahAnggotaPerWilayah = Anggota::query()
        ->where('status', 'aktif')
        ->where('tampil_di_situs', true)
        ->selectRaw('wilayah, COUNT(*) as jumlah')
        ->groupBy('wilayah')
        ->pluck('jumlah', 'wilayah');

    $daftarWilayah = array_slice(WilayahAnggota::OPTIONS, 0, 7);
    $daftarPengurus = Pengurus::query()->where('ditampilkan', true)->orderBy('urutan')->get();
    $pengurusPerKelompok = $daftarPengurus->groupBy('kelompok');
    $timEksekutif = collect(['sekretaris', 'bendahara', 'staf_khusus'])
        ->map(fn (string $kelompok): array => [
            'title' => Pengurus::KELOMPOK[$kelompok],
            'members' => ($pengurusPerKelompok->get($kelompok) ?? collect())
                ->map(fn (Pengurus $item): array => [
                    ...$item->only(['nama', 'inisial']),
                    'foto' => LayananBerkas::url($item->foto),
                ])
                ->values(),
        ])
        ->values();
    $bidang = $pengurusPerKelompok->get('bidang', collect())->groupBy('bidang')
        ->map(function ($anggotaBidang, string $namaBidang): array {
            $koordinator = $anggotaBidang->firstWhere('jabatan', 'Koordinator bidang');

            return [
                'title' => $namaBidang,
                'count' => $anggotaBidang->count(),
                'coordinator' => $koordinator?->nama,
                'members' => $anggotaBidang->where('jabatan', 'Anggota bidang')->pluck('nama')->values(),
            ];
        })
        ->values();
    $dewan = collect(['dewan_penasihat', 'dewan_pembina'])
        ->map(fn (string $kelompok): array => [
            'title' => Pengurus::KELOMPOK[$kelompok],
            'count' => $pengurusPerKelompok->get($kelompok, collect())->count(),
            'members' => $pengurusPerKelompok->get($kelompok, collect())->pluck('nama')->values(),
        ])
        ->values();

    return Inertia::render('TentangKami', [
        'organisasi' => [
            'inti' => $pengurusPerKelompok->get('inti', collect())->map(fn (Pengurus $item): array => [
                ...$item->only(['nama', 'inisial', 'jabatan', 'periode']),
                'foto' => LayananBerkas::url($item->foto),
            ])->values(),
            'timEksekutif' => $timEksekutif,
            'koordinatorWilayah' => $pengurusPerKelompok->get('koordinator_wilayah', collect())->map(fn (Pengurus $item): array => ['region' => $item->wilayah, 'name' => $item->nama])->values(),
            'bidang' => $bidang,
            'dewan' => $dewan,
        ],
        'keanggotaan' => [
            'total' => (int) $jumlahAnggotaPerWilayah->sum(),
            'wilayahAktif' => collect($daftarWilayah)
                ->filter(fn (string $wilayah): bool => (int) $jumlahAnggotaPerWilayah->get($wilayah, 0) > 0)
                ->count(),
            'daftarWilayah' => $daftarWilayah,
            'jumlahPerWilayah' => $jumlahAnggotaPerWilayah,
        ],
    ]);
})->name('about');

Route::get('/anggota', function () {
    $anggota = Anggota::query()
        ->where('status', 'aktif')
        ->where('tampil_di_situs', true)
        ->orderBy('nama')
        ->get(['nama', 'wilayah']);

    return Inertia::render('AnggotaPublik', [
        'jumlahAnggota' => $anggota->count(),
        'anggota' => $anggota,
        'wilayahOptions' => array_slice(WilayahAnggota::OPTIONS, 0, 7),
    ]);
})->name('anggota-publik.index');

Route::get('/cari', function (Request $request) {
    $filters = $request->validate([
        'q' => ['required', 'string', 'min:1', 'max:120'],
    ]);
    $kataKunci = trim($filters['q']);

    $berita = Berita::query()
        ->where('status', 'terbit')
        ->where(function ($query) use ($kataKunci): void {
            $query->where('judul', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('ringkasan', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('isi', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('kategori', 'ilike', '%'.$kataKunci.'%');
        })
        ->orderByDesc('diterbitkan_pada')
        ->limit(10)
        ->get(['judul', 'slug', 'ringkasan', 'kategori'])
        ->map(fn (Berita $item): array => [
            'jenis' => 'Berita',
            'judul' => $item->judul,
            'ringkasan' => $item->ringkasan,
            'url' => route('berita.show', $item->slug),
        ]);

    $dokumen = Dokumen::query()
        ->where('ditampilkan', true)
        ->where(function ($query) use ($kataKunci): void {
            $query->where('judul', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('nomor_dokumen', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('deskripsi', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('kategori', 'ilike', '%'.$kataKunci.'%');
        })
        ->orderByDesc('tanggal_dokumen')
        ->limit(10)
        ->get(['id', 'judul', 'deskripsi', 'kategori'])
        ->map(fn (Dokumen $item): array => [
            'jenis' => 'Dokumen',
            'judul' => $item->judul,
            'ringkasan' => $item->deskripsi,
            'url' => route('informasi.dokumen.unduh', $item->id),
        ]);

    $album = AlbumGaleri::query()
        ->where(function ($query) use ($kataKunci): void {
            $query->where('judul', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('deskripsi', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('lokasi', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('kategori', 'ilike', '%'.$kataKunci.'%');
        })
        ->orderByDesc('tanggal_album')
        ->limit(10)
        ->get(['judul', 'slug', 'deskripsi'])
        ->map(fn (AlbumGaleri $item): array => [
            'jenis' => 'Galeri',
            'judul' => $item->judul,
            'ringkasan' => $item->deskripsi,
            'url' => route('galeri.show', $item->slug),
        ]);

    $anggota = Anggota::query()
        ->where('status', 'aktif')
        ->where('tampil_di_situs', true)
        ->where(function ($query) use ($kataKunci): void {
            $query->where('nama', 'ilike', '%'.$kataKunci.'%')
                ->orWhere('wilayah', 'ilike', '%'.$kataKunci.'%');
        })
        ->orderBy('nama')
        ->limit(10)
        ->get(['nama', 'wilayah'])
        ->map(fn (Anggota $item): array => [
            'jenis' => 'Anggota',
            'judul' => $item->nama,
            'ringkasan' => $item->wilayah,
            'url' => route('anggota-publik.index'),
        ]);

    return Inertia::render('Pencarian', [
        'kataKunci' => $kataKunci,
        'hasil' => $berita->concat($dokumen)->concat($album)->concat($anggota)->values(),
    ]);
})->name('cari.index');

Route::get('/berita', function () {
    $waktuSekarang = now();

    return Inertia::render('Berita', [
        'berita' => Berita::query()
            ->where('status', 'terbit')
            ->whereNotNull('diterbitkan_pada')
            ->orderByRaw("CASE WHEN LOWER(kategori) LIKE '%duka%' AND diterbitkan_pada >= ? AND diterbitkan_pada <= ? THEN 0 ELSE 1 END", [$waktuSekarang->copy()->subDays(7), $waktuSekarang])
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
        'informasi_tambahan',
    ];

    $dataBerita = $berita->only($kolomBerita);
    $dataBerita['unggulan'] = str_contains(mb_strtolower($berita->kategori), 'duka')
        && $berita->diterbitkan_pada?->betweenIncluded(now()->subDays(7), now());

    return Inertia::render('DetailBerita', [
        'berita' => $dataBerita,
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
    ])->withViewData([
        'meta' => [
            'title' => $berita->judul.' — Paguyuban Purna Nindya',
            'description' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) ($berita->ringkasan ?: $berita->isi)))), 160),
            'image' => $berita->gambar ?: '/images/Pengukuhan.jpeg',
            'type' => 'article',
        ],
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

Route::get('/galeri/{slug}', function (string $slug) {
    $album = AlbumGaleri::query()
        ->with(['fotos:id,album_galeri_id,nama_file,teks_alternatif,urutan'])
        ->where('slug', $slug)
        ->firstOrFail();

    return Inertia::render('DetailGaleri', [
        'album' => $album->only([
            'id', 'judul', 'slug', 'kategori', 'deskripsi', 'tanggal_album', 'lokasi', 'sampul', 'fotos',
        ]),
        'albumLain' => AlbumGaleri::query()
            ->where('id', '!=', $album->id)
            ->withCount('fotos')
            ->orderByDesc('tanggal_album')
            ->limit(3)
            ->get(['id', 'judul', 'slug', 'tanggal_album', 'sampul']),
    ])->withViewData([
        'meta' => [
            'title' => $album->judul.' — Galeri Paguyuban Purna Nindya',
            'description' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) ($album->deskripsi ?: 'Album dokumentasi kegiatan Paguyuban Purna Nindya.')))), 160),
            'image' => $album->sampul ?: ($album->fotos->first()?->nama_file ? LayananBerkas::url($album->fotos->first()->nama_file) : '/images/Pengukuhan.jpeg'),
            'type' => 'article',
        ],
    ]);
})->name('galeri.show');

Route::get('/kontak', function () {
    return Inertia::render('Kontak');
})->name('kontak.index');

Route::get('/informasi', function () {
    return Inertia::render('Informasi', [
        'dokumen' => Dokumen::query()
            ->where('ditampilkan', true)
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

Route::get('/informasi/dokumen/{dokumen}/unduh', [DokumenController::class, 'download'])->name('informasi.dokumen.unduh');
