<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FilterGaleriRequest;
use App\Http\Requests\Admin\SimpanAlbumGaleriRequest;
use App\Models\AktivitasAdmin;
use App\Models\AlbumGaleri;
use App\Models\FotoGaleri;
use App\Services\LayananBerkas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class GaleriController
{
    public function __construct(private readonly LayananBerkas $berkas) {}

    public function index(FilterGaleriRequest $request): Response
    {
        $filters = $request->validated();

        $query = AlbumGaleri::query()->withCount('fotos')->latest('tanggal_album');

        if (! empty($filters['q'])) {
            $query->where(function ($albumQuery) use ($filters): void {
                $albumQuery->where('judul', 'ilike', '%'.$filters['q'].'%')
                    ->orWhere('deskripsi', 'ilike', '%'.$filters['q'].'%');
            });
        }

        $query->when($filters['kategori'] ?? null, fn ($albumQuery, $kategori) => $albumQuery->where('kategori', $kategori));
        $query->when($filters['wilayah'] ?? null, fn ($albumQuery, $wilayah) => $albumQuery->where('lokasi', $wilayah));
        $query->when($filters['tahun'] ?? null, fn ($albumQuery, $tahun) => $albumQuery->whereYear('tanggal_album', $tahun));

        return Inertia::render('Admin/Galeri/Index', [
            'album' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'jumlahAlbum' => AlbumGaleri::query()->count(),
            'jumlahFoto' => FotoGaleri::query()->count(),
            'jumlahKategori' => AlbumGaleri::query()->selectRaw('kategori, COUNT(*) as jumlah')->groupBy('kategori')->pluck('jumlah', 'kategori'),
            'wilayah' => AlbumGaleri::query()->whereNotNull('lokasi')->distinct()->orderBy('lokasi')->pluck('lokasi'),
            'tahun' => AlbumGaleri::query()->selectRaw('EXTRACT(YEAR FROM tanggal_album)::int as tahun')->distinct()->orderByDesc('tahun')->pluck('tahun'),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Galeri/Form', [
            'album' => null,
            'wilayah' => $this->daftarWilayah(),
        ]);
    }

    public function store(SimpanAlbumGaleriRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['judul', 'kategori', 'deskripsi', 'tanggal_album', 'lokasi']);
        $data['slug'] = $this->slugUnik($data['judul']);

        if ($request->hasFile('sampul')) {
            $data['sampul'] = $this->berkas->simpanGambar($request->file('sampul'), 'galeri');
        }

        $album = AlbumGaleri::query()->create($data);
        $this->simpanFoto($request, $album);
        AktivitasAdmin::catat($request->user(), 'membuat album galeri', $album->judul);

        $jumlahFoto = count($request->file('foto', []));

        if ($jumlahFoto > 0) {
            AktivitasAdmin::catat($request->user(), "menambahkan {$jumlahFoto} foto ke album", $album->judul);
        }

        return to_route('admin.galeri.edit', $album)->with('success', 'Album galeri berhasil dibuat.');
    }

    public function edit(Request $request, AlbumGaleri $galeri): Response
    {
        $galeri->load('fotos:id,album_galeri_id,nama_file,teks_alternatif,urutan');

        return Inertia::render('Admin/Galeri/Form', [
            'album' => $galeri->only([
                'id', 'judul', 'slug', 'kategori', 'deskripsi', 'tanggal_album', 'lokasi', 'sampul', 'fotos',
            ]),
            'wilayah' => $this->daftarWilayah(),
        ]);
    }

    public function update(SimpanAlbumGaleriRequest $request, AlbumGaleri $galeri): RedirectResponse
    {
        $jumlahFoto = count($request->file('foto', []));
        $data = $request->safe()->only(['judul', 'kategori', 'deskripsi', 'tanggal_album', 'lokasi']);
        $data['slug'] = $this->slugUnik($data['judul'], $galeri->id);
        $sampulSebelumnya = $galeri->sampul;

        if ($request->filled('sampul_foto_id')) {
            $fotoSampul = $galeri->fotos()->whereKey($request->integer('sampul_foto_id'))->first();

            if (! $fotoSampul) {
                throw ValidationException::withMessages(['sampul_foto_id' => 'Foto sampul harus berasal dari album ini.']);
            }

            $data['sampul'] = $fotoSampul->nama_file;
        }

        if ($request->hasFile('sampul')) {
            $data['sampul'] = $this->berkas->simpanGambar($request->file('sampul'), 'galeri');
        }

        $galeri->update($data);

        if ($sampulSebelumnya && $sampulSebelumnya !== $galeri->sampul && ! $galeri->fotos()->where('nama_file', $sampulSebelumnya)->exists()) {
            $this->berkas->hapusGambar($sampulSebelumnya, 'galeri');
        }

        $this->simpanFoto($request, $galeri);
        AktivitasAdmin::catat(
            $request->user(),
            $jumlahFoto > 0 ? "menambahkan {$jumlahFoto} foto ke album" : 'memperbarui album galeri',
            $galeri->judul,
        );

        return to_route('admin.galeri.edit', $galeri)->with('success', 'Perubahan album berhasil disimpan.');
    }

    public function destroy(Request $request, AlbumGaleri $galeri): RedirectResponse
    {
        AktivitasAdmin::catat($request->user(), 'menghapus album galeri', $galeri->judul);

        foreach ($galeri->fotos as $foto) {
            $this->berkas->hapusGambar($foto->nama_file, 'galeri');
        }

        $this->berkas->hapusGambar($galeri->sampul, 'galeri');
        $galeri->delete();

        return to_route('admin.galeri.index')->with('success', 'Album galeri berhasil dihapus.');
    }

    public function destroyFoto(Request $request, AlbumGaleri $galeri, FotoGaleri $foto): RedirectResponse
    {
        abort_unless($foto->album_galeri_id === $galeri->id, 404);

        AktivitasAdmin::catat($request->user(), 'menghapus foto dari album', $galeri->judul);

        $this->berkas->hapusGambar($foto->nama_file, 'galeri');
        $foto->delete();

        if ($galeri->sampul === $foto->nama_file) {
            $galeri->update(['sampul' => null]);
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    private function simpanFoto(SimpanAlbumGaleriRequest $request, AlbumGaleri $album): void
    {
        $urutanAwal = $album->fotos()->count();

        foreach ($request->file('foto', []) as $indeks => $file) {
            $foto = $album->fotos()->create([
                'nama_file' => $this->berkas->simpanGambar($file, 'galeri'),
                'urutan' => $urutanAwal + $indeks,
            ]);

            if (! $album->sampul) {
                $album->update(['sampul' => $foto->nama_file]);
            }
        }
    }

    private function slugUnik(string $judul, ?int $kecualiId = null): string
    {
        $dasar = Str::slug($judul) ?: 'album-galeri';
        $slug = $dasar;
        $nomor = 2;

        while (AlbumGaleri::query()->where('slug', $slug)->when($kecualiId, fn ($query) => $query->where('id', '!=', $kecualiId))->exists()) {
            $slug = $dasar.'-'.$nomor++;
        }

        return $slug;
    }

    /** @return list<string> */
    private function daftarWilayah(): array
    {
        return collect(['Pusat', 'Jabodetabek', 'Jawa Barat', 'Wilayah I', 'Wilayah II', 'Wilayah III', 'Wilayah IV', 'Wilayah V', 'Wilayah VI', 'Wilayah VII'])
            ->merge(AlbumGaleri::query()->whereNotNull('lokasi')->distinct()->pluck('lokasi'))
            ->unique()
            ->values()
            ->all();
    }
}
