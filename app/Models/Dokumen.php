<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'judul',
    'slug',
    'kategori',
    'nomor_dokumen',
    'deskripsi',
    'nama_file',
    'format_file',
    'ukuran_file',
    'tanggal_dokumen',
    'berlaku_sampai',
    'jumlah_unduhan',
    'ditampilkan',
    'user_id',
])]
class Dokumen extends Model
{
    /** @var list<string> */
    public const KATEGORI = ['ART', 'Produk hukum', 'Legalitas', 'Laporan', 'Dasar hukum', 'Formulir', 'Panduan'];

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ukuran_file' => 'integer',
            'tanggal_dokumen' => 'date',
            'berlaku_sampai' => 'date',
            'jumlah_unduhan' => 'integer',
            'ditampilkan' => 'boolean',
        ];
    }
}
