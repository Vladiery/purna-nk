<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property \Illuminate\Support\Carbon|null $diterbitkan_pada
 */

#[Fillable([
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
    'status',
    'diterbitkan_pada',
    'informasi_tambahan',
])]

class Berita extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unggulan' => 'boolean',
            'diterbitkan_pada' => 'datetime',
            'informasi_tambahan' => 'array',
        ];
    }

    /**
     * Terapkan filter daftar berita pada panel admin.
     *
     * @param  Builder<Berita>  $query
     * @param  array{q?: string|null, kategori?: string|null, wilayah?: string|null, tahun?: int|null}  $filters
     * @return Builder<Berita>
     */
    public function scopeSaring(Builder $query, array $filters): Builder
    {
        $kategori = $filters['kategori'] ?? null;

        return $query
            ->when(filled($filters['q'] ?? null), fn (Builder $q) => $q->where(function (Builder $q) use ($filters): void {
                $q->where('judul', 'ilike', '%'.$filters['q'].'%')
                    ->orWhere('isi', 'ilike', '%'.$filters['q'].'%');
            }))
            ->when($kategori === 'Draf', fn (Builder $q) => $q->where('status', 'draft'))
            ->when(
                filled($kategori) && $kategori !== 'Semua' && $kategori !== 'Draf',
                fn (Builder $q) => $kategori === 'Informasi'
                    ? $q->whereRaw('LOWER(kategori) NOT LIKE ?', ['%duka%'])
                        ->whereRaw('LOWER(kategori) NOT LIKE ?', ['%sakit%'])
                        ->whereRaw('LOWER(kategori) NOT LIKE ?', ['%acara%'])
                    : $q->where('kategori', 'ilike', '%'.mb_strtolower($kategori).'%'),
            )
            ->when(
                filled($filters['wilayah'] ?? null),
                fn (Builder $q) => $q->where('lokasi', $filters['wilayah'] === 'Pusat' ? null : $filters['wilayah']),
            )
            ->when(filled($filters['tahun'] ?? null), fn (Builder $q) => $q->whereYear('diterbitkan_pada', $filters['tahun']));
    }

    /**
     * Urutkan berita duka yang masih baru lebih dahulu, lalu berita terbaru.
     *
     * @param  Builder<Berita>  $query
     * @return Builder<Berita>
     */
    public function scopeUrutPrioritas(Builder $query): Builder
    {
        $waktuSekarang = now();

        return $query
            ->orderByRaw(
                "CASE WHEN status = 'terbit' AND LOWER(kategori) LIKE '%duka%' AND diterbitkan_pada >= ? AND diterbitkan_pada <= ? THEN 0 ELSE 1 END",
                [$waktuSekarang->copy()->subDays(7), $waktuSekarang],
            )
            ->orderByDesc('diterbitkan_pada')
            ->orderByDesc('updated_at');
    }

    /**
     * Jumlah berita per kategori tampilan pada panel admin.
     *
     * @return array<string, int>
     */
    public static function jumlahPerKategori(): array
    {
        $jumlahAsli = self::query()
            ->selectRaw('kategori, COUNT(*) as jumlah')
            ->groupBy('kategori')
            ->pluck('jumlah', 'kategori');

        return [
            'Semua' => self::query()->count(),
            'Duka' => $jumlahAsli->filter(fn ($jumlah, $kategori) => str_contains(mb_strtolower($kategori), 'duka'))->sum(),
            'Sakit' => $jumlahAsli->filter(fn ($jumlah, $kategori) => str_contains(mb_strtolower($kategori), 'sakit'))->sum(),
            'Acara' => $jumlahAsli->filter(fn ($jumlah, $kategori) => str_contains(mb_strtolower($kategori), 'acara'))->sum(),
            'Informasi' => $jumlahAsli->filter(fn ($jumlah, $kategori) => ! str_contains(mb_strtolower($kategori), 'duka')
                && ! str_contains(mb_strtolower($kategori), 'sakit')
                && ! str_contains(mb_strtolower($kategori), 'acara'))->sum(),
            'Draf' => self::query()->where('status', 'draft')->count(),
        ];
    }
}
