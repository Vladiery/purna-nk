<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FilterBeritaRequest;
use App\Http\Requests\Admin\HapusBeritaMassalRequest;
use App\Http\Requests\Admin\SimpanBeritaRequest;
use App\Models\AktivitasAdmin;
use App\Models\Berita;
use App\Services\LayananBerkas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class BeritaController
{
    public function __construct(private readonly LayananBerkas $berkas) {}

    public function index(FilterBeritaRequest $request): Response
    {
        $filters = $request->validated();

        $waktuSekarang = now();
        $batasPrioritas = $waktuSekarang->copy()->subDays(7);

        $berita = Berita::query()
            ->select([
                'id', 'judul', 'kategori', 'lokasi', 'status', 'diterbitkan_pada', 'updated_at', 'unggulan',
            ])
            ->saring($filters)
            ->urutPrioritas()
            ->get()
            ->map(fn (Berita $item): array => [
                'id' => $item->id,
                'judul' => $item->judul,
                'kategori' => $this->kategoriTampilan($item->kategori),
                'wilayah' => $item->lokasi ?: 'Pusat',
                'tanggal' => $item->diterbitkan_pada?->toDateString() ?? $item->updated_at->toDateString(),
                'status' => $item->status,
                'prioritasDukaAktif' => $item->status === 'terbit'
                    && str_contains(mb_strtolower($item->kategori), 'duka')
                    && $item->diterbitkan_pada?->betweenIncluded($batasPrioritas, $waktuSekarang),
            ]);

        return Inertia::render('Admin/Berita/Index', [
            'berita' => $berita,
            'filtros' => $filters,
            'jumlahKategori' => Berita::jumlahPerKategori(),
            'wilayah' => Berita::query()->whereNotNull('lokasi')->distinct()->orderBy('lokasi')->pluck('lokasi'),
            'tahun' => Berita::query()->whereNotNull('diterbitkan_pada')->selectRaw('EXTRACT(YEAR FROM diterbitkan_pada)::int as tahun')->distinct()->orderByDesc('tahun')->pluck('tahun'),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Berita/Form', [
            'berita' => null,
            'wilayah' => $this->daftarWilayah(),
        ]);
    }

    public function store(SimpanBeritaRequest $request): RedirectResponse
    {
        $data = $this->dataBerita($request);
        $data['slug'] = $this->slugUnik($data['judul']);
        $data['nama_penulis'] = $request->user()->name;
        $data['jabatan_penulis'] = 'Admin';
        $data['inisial_penulis'] = Str::upper(Str::substr($request->user()->name, 0, 2));
        $data['unggulan'] = $data['kategori'] === 'DUKA';
        $data['menit_baca'] = max(1, (int) ceil(str_word_count($data['isi']) / 200));
        $data['ringkasan'] = Str::limit(trim(preg_replace('/\s+/', ' ', $data['isi'])), 220);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->berkas->simpanGambar($request->file('gambar'), 'berita');
        }

        $berita = Berita::query()->create($data);
        AktivitasAdmin::catat(
            $request->user(),
            $data['status'] === 'terbit' ? 'menerbitkan berita' : 'menyimpan draf berita',
            $berita->judul,
        );

        return to_route('admin.berita.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(Request $request, Berita $berita): Response
    {
        return Inertia::render('Admin/Berita/Form', [
            'berita' => [
                'id' => $berita->id,
                'judul' => $berita->judul,
                'kategori' => $this->kategoriTampilan($berita->kategori),
                'isi' => $berita->isi,
                'gambar' => $berita->gambar,
                'lokasi' => $berita->lokasi,
                'tanggal' => $berita->diterbitkan_pada?->format('Y-m-d') ?? now()->format('Y-m-d'),
                'status' => $berita->status,
                'informasi_tambahan' => $berita->informasi_tambahan ?? [],
            ],
            'wilayah' => $this->daftarWilayah(),
        ]);
    }

    public function update(SimpanBeritaRequest $request, Berita $berita): RedirectResponse
    {
        $statusSebelumnya = $berita->status;
        $data = $this->dataBerita($request);
        $data['slug'] = $this->slugUnik($data['judul'], $berita->id);
        $data['nama_penulis'] = $berita->nama_penulis;
        $data['jabatan_penulis'] = $berita->jabatan_penulis ?: 'Admin';
        $data['inisial_penulis'] = $berita->inisial_penulis;
        $data['unggulan'] = $data['kategori'] === 'DUKA';
        $data['menit_baca'] = max(1, (int) ceil(str_word_count($data['isi']) / 200));
        $data['ringkasan'] = Str::limit(trim(preg_replace('/\s+/', ' ', $data['isi'])), 220);

        if ($request->hasFile('gambar')) {
            $this->berkas->hapusGambar($berita->gambar, 'berita');
            $data['gambar'] = $this->berkas->simpanGambar($request->file('gambar'), 'berita');
        } else {
            unset($data['gambar']);
        }

        $berita->update($data);
        AktivitasAdmin::catat(
            $request->user(),
            $data['status'] === 'terbit' && $statusSebelumnya !== 'terbit'
                ? 'menerbitkan berita'
                : ($data['status'] === 'draft' ? 'memperbarui draf berita' : 'memperbarui berita'),
            $berita->judul,
        );

        return to_route('admin.berita.index')->with('success', 'Perubahan berita berhasil disimpan.');
    }

    public function destroy(Request $request, Berita $berita): RedirectResponse
    {
        AktivitasAdmin::catat($request->user(), 'menghapus berita', $berita->judul);

        $this->berkas->hapusGambar($berita->gambar, 'berita');
        $berita->delete();

        return to_route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    public function destroyBatch(HapusBeritaMassalRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $beritaTerpilih = Berita::query()->whereIn('id', $validated['ids'])->get();

        DB::transaction(function () use ($request, $beritaTerpilih): void {
            foreach ($beritaTerpilih as $berita) {
                AktivitasAdmin::catat($request->user(), 'menghapus berita', $berita->judul);
                $berita->delete();
            }
        });

        foreach ($beritaTerpilih as $berita) {
            $this->berkas->hapusGambar($berita->gambar, 'berita');
        }

        return back()->with('success', $beritaTerpilih->count().' berita berhasil dihapus.');
    }

    /** @return array<string, mixed> */
    private function dataBerita(SimpanBeritaRequest $request): array
    {
        $data = $request->safe()->except(['gambar', 'tanggal']);
        $data['kategori'] = $request->string('kategori')->upper()->toString();
        $data['lokasi'] = $request->input('lokasi') ?: null;
        $data['diterbitkan_pada'] = $request->date('tanggal');
        $data['informasi_tambahan'] = collect($request->input('informasi_tambahan', []))
            ->filter(fn (array $row): bool => filled($row['label'] ?? null) && filled($row['nilai'] ?? null))
            ->values()
            ->all();

        return $data;
    }

    private function kategoriTampilan(string $kategori): string
    {
        $kategori = mb_strtolower($kategori);

        return match (true) {
            str_contains($kategori, 'duka') => 'Duka',
            str_contains($kategori, 'sakit') => 'Sakit',
            str_contains($kategori, 'acara') => 'Acara',
            default => 'Informasi',
        };
    }

    private function slugUnik(string $judul, ?int $kecualiId = null): string
    {
        $dasar = Str::slug($judul) ?: 'berita';
        $slug = $dasar;
        $nomor = 2;

        while (Berita::query()->where('slug', $slug)->when($kecualiId, fn ($query) => $query->where('id', '!=', $kecualiId))->exists()) {
            $slug = $dasar.'-'.$nomor++;
        }

        return $slug;
    }

    /** @return list<string> */
    private function daftarWilayah(): array
    {
        return collect(['Pusat', 'Jabodetabek', 'Jawa Barat', 'Wilayah I', 'Wilayah II', 'Wilayah III', 'Wilayah IV', 'Wilayah V', 'Wilayah VI', 'Wilayah VII'])
            ->merge(Berita::query()->whereNotNull('lokasi')->distinct()->pluck('lokasi'))
            ->unique()
            ->values()
            ->all();
    }
}
