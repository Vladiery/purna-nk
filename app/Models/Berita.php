<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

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
        ];
    }
}
