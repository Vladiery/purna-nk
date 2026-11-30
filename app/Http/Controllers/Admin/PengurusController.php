<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SimpanPengurusRequest;
use App\Models\AktivitasAdmin;
use App\Models\Anggota;
use App\Models\Pengurus;
use App\Services\LayananBerkas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PengurusController
{
    public function __construct(private readonly LayananBerkas $berkas) {}

    public function index(Request $request): Response
    {
        $pengurus = Pengurus::query()
            ->with('anggota:id,nama,nomor_anggota')
            ->orderBy('urutan')
            ->get()
            ->map(fn (Pengurus $item): array => [
                ...$item->only(['id', 'nama', 'inisial', 'kelompok', 'jabatan', 'wilayah', 'bidang', 'periode', 'urutan', 'ditampilkan']),
                'foto' => LayananBerkas::url($item->foto),
                'anggota' => $item->anggota?->only(['id', 'nama', 'nomor_anggota']),
            ]);

        return Inertia::render('Admin/Pengurus/Index', [
            'pengurus' => $pengurus,
            'kelompok' => Pengurus::KELOMPOK,
            'jumlahKelompok' => Pengurus::query()
                ->selectRaw('kelompok, COUNT(*) as jumlah')
                ->groupBy('kelompok')
                ->pluck('jumlah', 'kelompok'),
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->form($request, null);
    }

    public function store(SimpanPengurusRequest $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['inisial'] = $this->inisial($data['nama']);
        $data['ditampilkan'] = $data['ditampilkan'] ?? true;
        unset($data['hapus_foto']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->berkas->simpanBerkas($request->file('foto'), 'pengurus');
        }

        $pengurus = Pengurus::query()->create($data);
        AktivitasAdmin::catat($request->user(), 'menambahkan pengurus', $pengurus->nama);

        return to_route('admin.pengurus.index')->with('success', 'Pengurus berhasil ditambahkan.');
    }

    public function edit(Request $request, Pengurus $pengurus): Response
    {
        return $this->form($request, $pengurus);
    }

    public function update(SimpanPengurusRequest $request, Pengurus $pengurus): RedirectResponse
    {
        $data = $this->validatedData($request);
        $hapusFoto = (bool) ($data['hapus_foto'] ?? false);
        unset($data['hapus_foto']);
        $data['inisial'] = $this->inisial($data['nama']);

        if ($hapusFoto && $pengurus->foto) {
            $this->berkas->hapusBerkas($pengurus->foto);
            $data['foto'] = null;
        }

        if ($request->hasFile('foto')) {
            $this->berkas->hapusBerkas($pengurus->foto);
            $data['foto'] = $this->berkas->simpanBerkas($request->file('foto'), 'pengurus');
        } else {
            unset($data['foto']);
        }

        $pengurus->update($data);
        AktivitasAdmin::catat($request->user(), 'memperbarui pengurus', $pengurus->nama);

        return to_route('admin.pengurus.index')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(Request $request, Pengurus $pengurus): RedirectResponse
    {
        $this->berkas->hapusBerkas($pengurus->foto);

        $nama = $pengurus->nama;
        $pengurus->delete();
        AktivitasAdmin::catat($request->user(), 'menghapus pengurus', $nama);

        return to_route('admin.pengurus.index')->with('success', 'Data pengurus berhasil dihapus.');
    }

    private function form(Request $request, ?Pengurus $pengurus): Response
    {
        return Inertia::render('Admin/Pengurus/Form', [
            'pengurus' => $pengurus ? [
                ...$pengurus->only(['id', 'nama', 'kelompok', 'jabatan', 'wilayah', 'bidang', 'periode', 'anggota_id', 'urutan', 'ditampilkan']),
                'foto' => LayananBerkas::url($pengurus->foto),
            ] : null,
            'kelompok' => Pengurus::KELOMPOK,
            'anggota' => Anggota::query()->orderBy('nama')->get(['id', 'nama', 'nomor_anggota']),
        ]);
    }

    /** @return array<string, mixed> */
    private function validatedData(SimpanPengurusRequest $request): array
    {
        return $request->validated();
    }

    private function inisial(string $nama): string
    {
        return Str::of($nama)
            ->squish()
            ->explode(' ')
            ->map(fn (string $bagian): string => mb_strtoupper(mb_substr(preg_replace('/[^\pL\pN]/u', '', $bagian), 0, 1)))
            ->filter()
            ->take(2)
            ->implode('');
    }
}
