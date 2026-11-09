<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'judul',
    'slug',
    'kategori',
    'deskripsi',
    'nama_file',
    'format_file',
    'ukuran_file',
    'tanggal_dokumen',
])]
class Dokumen extends Model
{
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
        ];
    }
}
