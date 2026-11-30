<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\IzinPanel;
use App\Support\WilayahAnggota;
use Database\Factories\AnggotaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    /** @use HasFactory<AnggotaFactory> */
    use HasFactory;

    protected $fillable = [
        'nomor_anggota',
        'wilayah',
        'nama',
        'alamat',
        'telepon',
        'status',
        'tampil_di_situs',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tampil_di_situs' => 'boolean',
        ];
    }

    /**
     * Batasi daftar anggota sesuai wilayah yang boleh dikelola pengguna.
     *
     * @param  Builder<Anggota>  $query
     * @return Builder<Anggota>
     */
    public function scopeTerlihatOleh(Builder $query, User $user): Builder
    {
        if ($user->can(IzinPanel::KELOLA_ANGGOTA)) {
            return $query;
        }

        $wilayah = WilayahAnggota::normalize($user->wilayah);

        if ($wilayah !== null && $user->can(IzinPanel::KELOLA_ANGGOTA_WILAYAH)) {
            return $query->where('wilayah', $wilayah);
        }

        // Pengguna tanpa izin anggota tidak boleh melihat satu baris pun.
        return $query->whereRaw('1 = 0');
    }

    /**
     * Terapkan filter daftar anggota dari halaman panel.
     *
     * @param  Builder<Anggota>  $query
     * @param  array{q?: string|null, status?: string|null, wilayah?: string|null}  $filters
     * @return Builder<Anggota>
     */
    public function scopeSaring(Builder $query, array $filters): Builder
    {
        $kataKunci = trim((string) ($filters['q'] ?? ''));
        $status = strtolower((string) ($filters['status'] ?? 'semua'));
        $wilayah = (string) ($filters['wilayah'] ?? '');

        return $query
            ->when($kataKunci !== '', fn (Builder $q) => $q->where(function (Builder $q) use ($kataKunci): void {
                $q->where('nama', 'like', "%{$kataKunci}%")
                    ->orWhere('nomor_anggota', 'like', "%{$kataKunci}%")
                    ->orWhere('alamat', 'like', "%{$kataKunci}%")
                    ->orWhere('telepon', 'like', "%{$kataKunci}%");
            }))
            ->when($status !== '' && $status !== 'semua', fn (Builder $q) => $q->where('status', $status))
            ->when($wilayah !== '', fn (Builder $q) => $q->where('wilayah', $wilayah));
    }
}
