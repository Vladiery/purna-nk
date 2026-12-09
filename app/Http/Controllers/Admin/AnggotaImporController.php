<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FilterAnggotaRequest;
use App\Http\Requests\Admin\ImporAnggotaRequest;
use App\Http\Requests\Admin\PratinjauImporAnggotaRequest;
use App\Models\AktivitasAdmin;
use App\Models\Anggota;
use App\Policies\AnggotaPolicy;
use App\Services\AnggotaSpreadsheetService;
use App\Support\WilayahAnggota;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Gate;

class AnggotaImporController
{
    public function __construct(private readonly AnggotaPolicy $kebijakanAnggota) {}

    /**
     * Mengunduh templat impor Excel (.xlsx).
     */
    public function downloadTemplate(AnggotaSpreadsheetService $layananSpreadsheet): HttpResponse
    {
        $kontenTemplat = $layananSpreadsheet->buatTemplatXlsx();

        return response($kontenTemplat, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="templat-impor-anggota-purna-nindya.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Mengunduh templat impor CSV.
     */
    public function downloadCsvTemplate(AnggotaSpreadsheetService $layananSpreadsheet): HttpResponse
    {
        return response($layananSpreadsheet->buatTemplatCsv(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="templat-impor-anggota-purna-nindya.csv"',
        ]);
    }

    /**
     * Mengekspor data anggota sesuai filter dan cakupan akses pengguna dalam format Excel (.xlsx).
     */
    public function export(FilterAnggotaRequest $request, AnggotaSpreadsheetService $layananSpreadsheet): HttpResponse
    {
        Gate::authorize('viewAny', Anggota::class);

        $daftarAnggota = Anggota::query()
            ->terlihatOleh($request->user())
            ->saring($request->validated())
            ->orderBy('id')
            ->get(['nomor_anggota', 'nama', 'alamat', 'telepon', 'wilayah', 'status', 'tampil_di_situs']);

        $tanggal = now()->format('Y-m-d');

        return response($layananSpreadsheet->buatEksporXlsx($daftarAnggota), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="data-anggota-purna-nindya-'.$tanggal.'.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Mengekspor data anggota sesuai filter dan cakupan akses pengguna dalam format CSV.
     */
    public function exportCsv(FilterAnggotaRequest $request, AnggotaSpreadsheetService $layananSpreadsheet): HttpResponse
    {
        Gate::authorize('viewAny', Anggota::class);

        $daftarAnggota = Anggota::query()
            ->terlihatOleh($request->user())
            ->saring($request->validated())
            ->orderBy('id')
            ->get(['nomor_anggota', 'nama', 'alamat', 'telepon', 'wilayah', 'status', 'tampil_di_situs']);

        $tanggal = now()->format('Y-m-d');

        return response($layananSpreadsheet->buatEksporCsv($daftarAnggota), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="data-anggota-purna-nindya-'.$tanggal.'.csv"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Memvalidasi berkas spreadsheet dan menampilkan pratinjau impor.
     */
    public function previewImport(PratinjauImporAnggotaRequest $request, AnggotaSpreadsheetService $layananSpreadsheet): JsonResponse
    {
        Gate::authorize('import', Anggota::class);

        $barisAnggota = $layananSpreadsheet->bacaBerkasUnggah($request->file('berkas'));
        $hasilAnalisis = $layananSpreadsheet->analisisBarisImpor($barisAnggota, $this->batasWilayahPengguna($request));

        return response()->json($hasilAnalisis);
    }

    /**
     * Mengimpor data beberapa anggota sekaligus.
     */
    public function import(ImporAnggotaRequest $request, AnggotaSpreadsheetService $layananSpreadsheet): RedirectResponse
    {
        Gate::authorize('import', Anggota::class);

        $rows = [];

        if ($request->has('anggota_batch') && is_array($request->input('anggota_batch'))) {
            $rows = $request->input('anggota_batch');
        } elseif ($request->hasFile('berkas')) {
            $barisImpor = $layananSpreadsheet->bacaBerkasUnggah($request->file('berkas'));
            $hasilAnalisis = $layananSpreadsheet->analisisBarisImpor($barisImpor, $this->batasWilayahPengguna($request));
            $rows = $hasilAnalisis['data_valid'];
        }

        if (empty($rows)) {
            return back()->with('error', 'Tidak ada data anggota valid yang dapat diimpor.');
        }

        $batasWilayah = $this->batasWilayahPengguna($request);

        $diimpor = 0;
        $diperbarui = 0;
        $dilewati = 0;

        foreach ($rows as $row) {
            if (empty($row['nomor_anggota']) || empty($row['nama'])) {
                continue;
            }

            $wilayahBaris = WilayahAnggota::normalize($row['wilayah'] ?? null, $row['alamat'] ?? null);
            $anggotaTersimpan = Anggota::query()->where('nomor_anggota', $row['nomor_anggota'])->first();

            if ($batasWilayah !== null) {
                $wilayahTujuan = $anggotaTersimpan !== null
                    ? (WilayahAnggota::normalize($anggotaTersimpan->wilayah) ?? $wilayahBaris)
                    : $wilayahBaris;

                if ($wilayahTujuan !== null && $wilayahTujuan !== $batasWilayah) {
                    $dilewati++;

                    continue;
                }
            }

            if ($anggotaTersimpan) {
                $anggotaTersimpan->update([
                    'nama' => $row['nama'],
                    'alamat' => $row['alamat'] ?? $anggotaTersimpan->alamat,
                    'wilayah' => $batasWilayah ?? $wilayahBaris ?? $anggotaTersimpan->wilayah,
                    'telepon' => $row['telepon'] ?? $anggotaTersimpan->telepon,
                    'status' => $row['status'] ?? $anggotaTersimpan->status,
                    'tampil_di_situs' => $row['tampil_di_situs'] ?? $anggotaTersimpan->tampil_di_situs,
                ]);
                $diperbarui++;
            } else {
                Anggota::query()->create([
                    'nomor_anggota' => $row['nomor_anggota'],
                    'nama' => $row['nama'],
                    'alamat' => $row['alamat'] ?? null,
                    'wilayah' => $batasWilayah ?? $wilayahBaris,
                    'telepon' => $row['telepon'] ?? null,
                    'status' => $row['status'] ?? 'aktif',
                    'tampil_di_situs' => $row['tampil_di_situs'] ?? true,
                ]);
                $diimpor++;
            }
        }

        AktivitasAdmin::catat(
            $request->user(),
            'mengimpor data anggota',
            $diimpor.' baru, '.$diperbarui.' diperbarui, '.$dilewati.' dilewati',
        );

        $pesan = "Proses impor berhasil: {$diimpor} data baru disimpan, {$diperbarui} data diperbarui.";

        if ($dilewati > 0) {
            $pesan .= " {$dilewati} baris dilewati karena berada di luar wilayah Anda.";
        }

        return redirect()->route('admin.anggota.index')->with('success', $pesan);
    }

    /**
     * Wilayah yang membatasi pengguna, null bila boleh mengelola semua wilayah.
     */
    private function batasWilayahPengguna(ImporAnggotaRequest|PratinjauImporAnggotaRequest $request): ?string
    {
        return $this->kebijakanAnggota->batasWilayah($request->user());
    }
}
