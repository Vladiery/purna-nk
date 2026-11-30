<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FilterAnggotaRequest;
use App\Http\Requests\Admin\HapusAnggotaMassalRequest;
use App\Http\Requests\Admin\SimpanAnggotaRequest;
use App\Models\AktivitasAdmin;
use App\Models\Anggota;
use App\Policies\AnggotaPolicy;
use App\Support\IzinPanel;
use App\Support\WilayahAnggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class AnggotaController
{
    public function __construct(private readonly AnggotaPolicy $kebijakanAnggota) {}

    /**
     * Display a listing of anggota.
     */
    public function index(FilterAnggotaRequest $request): InertiaResponse
    {
        Gate::authorize('viewAny', Anggota::class);

        $filters = $request->validated();
        $kataKunci = trim((string) ($filters['q'] ?? ''));
        $statusDipilih = strtolower((string) ($filters['status'] ?? 'semua')) ?: 'semua';
        $wilayahDipilih = (string) ($filters['wilayah'] ?? '');

        $queryTerlihat = Anggota::query()->terlihatOleh($request->user());

        $semuaCount = (clone $queryTerlihat)->count();
        $aktifCount = (clone $queryTerlihat)->where('status', 'aktif')->count();
        $nonaktifCount = (clone $queryTerlihat)->where('status', 'nonaktif')->count();
        $wafatCount = (clone $queryTerlihat)->where('status', 'wafat')->count();

        $anggota = (clone $queryTerlihat)
            ->saring($filters)
            ->orderBy('id')
            ->get([
                'id', 'nomor_anggota', 'nama', 'alamat', 'wilayah', 'telepon', 'status', 'tampil_di_situs',
            ]);

        return Inertia::render('Admin/Anggota/Index', [
            'anggota' => $anggota,
            'counts' => [
                'semua' => $semuaCount,
                'aktif' => $aktifCount,
                'nonaktif' => $nonaktifCount,
                'wafat' => $wafatCount,
            ],
            'wilayahOptions' => $this->wilayahOptionsPengguna($request),
            'filters' => [
                'q' => $kataKunci,
                'status' => $statusDipilih ?: 'semua',
                'wilayah' => $wilayahDipilih,
            ],
        ]);
    }

    /**
     * Store a newly created anggota.
     */
    public function store(SimpanAnggotaRequest $request): RedirectResponse
    {
        Gate::authorize('create', Anggota::class);

        $validated = $request->validated();

        $validated['wilayah'] = $this->pastikanWilayahDalamJangkauan($request, $validated['wilayah'] ?? null);
        $validated['tampil_di_situs'] = $validated['tampil_di_situs'] ?? true;

        $anggota = Anggota::query()->create($validated);
        AktivitasAdmin::catat($request->user(), 'menambahkan anggota', $anggota->nama);

        return back()->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Update the specified anggota.
     */
    public function update(SimpanAnggotaRequest $request, Anggota $anggota): RedirectResponse
    {
        Gate::authorize('update', $anggota);

        $validated = $request->validated();

        $validated['wilayah'] = $this->pastikanWilayahDalamJangkauan(
            $request,
            $validated['wilayah'] ?? $anggota->wilayah,
        );

        $anggota->update($validated);
        AktivitasAdmin::catat($request->user(), 'memperbarui anggota', $anggota->nama);

        return back()->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Toggle visibility on public site.
     */
    public function toggleDiSitus(Request $request, Anggota $anggota): RedirectResponse
    {
        Gate::authorize('update', $anggota);

        if ($anggota->status === 'wafat') {
            return back()->with('error', 'Status wafat tidak dapat ditampilkan di situs.');
        }

        $anggota->update([
            'tampil_di_situs' => ! $anggota->tampil_di_situs,
        ]);
        AktivitasAdmin::catat(
            $request->user(),
            $anggota->tampil_di_situs ? 'menampilkan anggota di situs' : 'menyembunyikan anggota dari situs',
            $anggota->nama,
        );

        return back()->with('success', 'Status visibilitas di situs berhasil diubah.');
    }

    /**
     * Delete the specified anggota.
     */
    public function destroy(Request $request, Anggota $anggota): RedirectResponse
    {
        Gate::authorize('delete', $anggota);

        AktivitasAdmin::catat($request->user(), 'menghapus anggota', $anggota->nama);
        $anggota->delete();

        return back()->with('success', 'Anggota berhasil dihapus.');
    }

    /**
     * Delete selected anggota in one request.
     */
    public function destroyBatch(HapusAnggotaMassalRequest $request): RedirectResponse
    {
        Gate::authorize('deleteAny', Anggota::class);

        $validated = $request->validated();

        $anggotaTerpilih = Anggota::query()
            ->terlihatOleh($request->user())
            ->whereIn('id', $validated['ids'])
            ->get(['id', 'nama']);

        abort_unless(
            $anggotaTerpilih->count() === count($validated['ids']),
            403,
            'Sebagian anggota berada di luar wilayah yang dapat Anda kelola.',
        );

        $jumlahDihapus = $anggotaTerpilih->count();

        foreach ($anggotaTerpilih as $anggota) {
            AktivitasAdmin::catat($request->user(), 'menghapus anggota', $anggota->nama);
        }

        Anggota::query()->whereKey($anggotaTerpilih->modelKeys())->delete();

        return back()->with('success', "{$jumlahDihapus} anggota berhasil dihapus.");
    }

    /**
     * Pilihan wilayah yang boleh dipakai pengguna pada filter dan formulir.
     *
     * @return list<string>
     */
    private function wilayahOptionsPengguna(Request $request): array
    {
        $batasWilayah = $this->batasWilayahPengguna($request);

        if ($batasWilayah === null) {
            return WilayahAnggota::OPTIONS;
        }

        return array_values(array_filter(
            WilayahAnggota::OPTIONS,
            fn (string $wilayah): bool => $wilayah === $batasWilayah,
        ));
    }

    /**
     * Wilayah yang membatasi pengguna, null bila boleh mengelola semua wilayah.
     */
    private function batasWilayahPengguna(Request $request): ?string
    {
        return $this->kebijakanAnggota->batasWilayah($request->user());
    }

    /**
     * Pastikan wilayah tujuan masih dalam jangkauan pengguna.
     */
    private function pastikanWilayahDalamJangkauan(Request $request, ?string $wilayah): ?string
    {
        if ($request->user()->can(IzinPanel::KELOLA_ANGGOTA)) {
            return $wilayah;
        }

        $wilayahPengguna = $this->kebijakanAnggota->userWilayah($request->user());

        if ($wilayahPengguna === null) {
            throw ValidationException::withMessages([
                'wilayah' => 'Akun Anda belum memiliki wilayah sehingga belum dapat mengelola anggota.',
            ]);
        }

        if (WilayahAnggota::normalize($wilayah) !== $wilayahPengguna) {
            throw ValidationException::withMessages([
                'wilayah' => 'Anda hanya dapat mengelola anggota pada '.$wilayahPengguna.'.',
            ]);
        }

        return $wilayahPengguna;
    }
}
