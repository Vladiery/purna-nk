<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FilterDokumenRequest;
use App\Http\Requests\Admin\HapusDokumenMassalRequest;
use App\Http\Requests\Admin\SimpanDokumenRequest;
use App\Http\Requests\Admin\UbahVisibilitasDokumenRequest;
use App\Models\AktivitasAdmin;
use App\Models\Dokumen;
use App\Services\LayananBerkas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController
{
    public function __construct(private readonly LayananBerkas $berkas) {}

    public function index(FilterDokumenRequest $request): Response
    {
        $filters = $request->validated();

        $query = Dokumen::query()
            ->with('pengunggah:id,name')
            ->orderByDesc('tanggal_dokumen')
            ->orderByDesc('id');

        if (! empty($filters['q'])) {
            $query->where(function ($dokumenQuery) use ($filters): void {
                $dokumenQuery->where('judul', 'ilike', '%'.$filters['q'].'%')
                    ->orWhere('nomor_dokumen', 'ilike', '%'.$filters['q'].'%');
            });
        }

        $query->when($filters['kategori'] ?? null, fn ($dokumenQuery, $kategori) => $dokumenQuery->where('kategori', $kategori));
        $query->when($filters['tampilan'] ?? null, fn ($dokumenQuery, $tampilan) => $dokumenQuery->where('ditampilkan', $tampilan === 'tampil'));

        return Inertia::render('Admin/Dokumen/Index', [
            'dokumen' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'jumlahDokumen' => Dokumen::query()->count(),
            'jumlahDitampilkan' => Dokumen::query()->where('ditampilkan', true)->count(),
            'jumlahKategori' => Dokumen::query()->selectRaw('kategori, COUNT(*) as jumlah')->groupBy('kategori')->pluck('jumlah', 'kategori'),
            'kategori' => Dokumen::KATEGORI,
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Dokumen/Form', [
            'dokumen' => null,
            'kategori' => Dokumen::KATEGORI,
        ]);
    }

    public function store(SimpanDokumenRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'judul', 'kategori', 'nomor_dokumen', 'tanggal_dokumen', 'berlaku_sampai', 'deskripsi', 'ditampilkan',
        ]);
        $data['slug'] = $this->slugUnik($data['judul']);
        $data['user_id'] = $request->user()->id;
        $this->setBerkas($data, $request->file('berkas'));

        $dokumen = Dokumen::query()->create($data);
        AktivitasAdmin::catat($request->user(), 'mengunggah dokumen', $dokumen->judul);

        return to_route('admin.dokumen.create')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit(Request $request, Dokumen $dokumen): Response
    {
        $dokumen->loadMissing('pengunggah:id,name');

        return Inertia::render('Admin/Dokumen/Form', [
            'dokumen' => [
                ...$dokumen->only([
                    'id', 'judul', 'kategori', 'nomor_dokumen', 'deskripsi', 'nama_file', 'format_file',
                    'ukuran_file', 'tanggal_dokumen', 'berlaku_sampai', 'ditampilkan',
                ]),
                'pengunggah' => $dokumen->pengunggah?->only('name'),
            ],
            'kategori' => Dokumen::KATEGORI,
        ]);
    }

    public function update(SimpanDokumenRequest $request, Dokumen $dokumen): RedirectResponse
    {
        $data = $request->safe()->only([
            'judul', 'kategori', 'nomor_dokumen', 'tanggal_dokumen', 'berlaku_sampai', 'deskripsi', 'ditampilkan',
        ]);
        $data['slug'] = $this->slugUnik($data['judul'], $dokumen->id);
        $berkasLama = $dokumen->nama_file;

        if ($request->hasFile('berkas')) {
            $this->setBerkas($data, $request->file('berkas'));
        }

        $dokumen->update($data);

        if ($berkasLama !== $dokumen->nama_file) {
            $this->berkas->hapusBerkas($berkasLama, 'dokumen');
        }

        AktivitasAdmin::catat($request->user(), 'memperbarui dokumen', $dokumen->judul);

        return to_route('admin.dokumen.edit', $dokumen)->with('success', 'Perubahan dokumen berhasil disimpan.');
    }

    public function updateVisibility(UbahVisibilitasDokumenRequest $request, Dokumen $dokumen): RedirectResponse
    {
        $data = $request->validated();

        $dokumen->update($data);
        $aksi = $dokumen->ditampilkan ? 'menampilkan dokumen' : 'menyembunyikan dokumen';
        AktivitasAdmin::catat($request->user(), $aksi, $dokumen->judul);

        return back()->with('success', $dokumen->ditampilkan ? 'Dokumen ditampilkan di situs.' : 'Dokumen disembunyikan dari situs.');
    }

    public function destroy(Request $request, Dokumen $dokumen): RedirectResponse
    {
        AktivitasAdmin::catat($request->user(), 'menghapus dokumen', $dokumen->judul);
        $this->berkas->hapusBerkas($dokumen->nama_file, 'dokumen');
        $dokumen->delete();

        return to_route('admin.dokumen.index')->with('success', 'Dokumen berhasil dihapus.');
    }

    public function destroyBatch(HapusDokumenMassalRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $dokumenTerpilih = Dokumen::query()->whereIn('id', $validated['ids'])->get();

        DB::transaction(function () use ($request, $dokumenTerpilih): void {
            foreach ($dokumenTerpilih as $dokumen) {
                AktivitasAdmin::catat($request->user(), 'menghapus dokumen', $dokumen->judul);
                $dokumen->delete();
            }
        });

        foreach ($dokumenTerpilih as $dokumen) {
            $this->berkas->hapusBerkas($dokumen->nama_file, 'dokumen');
        }

        return back()->with('success', $dokumenTerpilih->count().' dokumen berhasil dihapus.');
    }

    public function download(Dokumen $dokumen): BinaryFileResponse|StreamedResponse
    {
        abort_unless($dokumen->ditampilkan, 404);

        $disk = Storage::disk('public');

        if ($disk->exists($dokumen->nama_file)) {
            $dokumen->increment('jumlah_unduhan');

            return $disk->download($dokumen->nama_file, $this->namaUnduhan($dokumen));
        }

        $pathLama = public_path('dokumen/'.basename($dokumen->nama_file));
        abort_unless(is_file($pathLama), 404);

        $dokumen->increment('jumlah_unduhan');

        return response()->download($pathLama, $this->namaUnduhan($dokumen));
    }

    /** @param array<string, mixed> $data */
    private function setBerkas(array &$data, UploadedFile $berkas): void
    {
        $data['nama_file'] = $this->berkas->simpanBerkas($berkas, 'dokumen');
        $data['format_file'] = Str::upper($berkas->getClientOriginalExtension());
        $data['ukuran_file'] = $berkas->getSize();
    }

    private function slugUnik(string $judul, ?int $kecualiId = null): string
    {
        $dasar = Str::slug($judul) ?: 'dokumen';
        $slug = $dasar;
        $nomor = 2;

        while (Dokumen::query()->where('slug', $slug)->when($kecualiId, fn ($query) => $query->whereKeyNot($kecualiId))->exists()) {
            $slug = $dasar.'-'.$nomor++;
        }

        return $slug;
    }

    private function namaUnduhan(Dokumen $dokumen): string
    {
        return Str::slug($dokumen->judul).'.'.Str::lower($dokumen->format_file);
    }
}
