<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AlbumGaleriFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['judul', 'slug', 'kategori', 'deskripsi', 'tanggal_album', 'lokasi', 'sampul'])]
class AlbumGaleri extends Model
{
    /** @use HasFactory<AlbumGaleriFactory> */
    use HasFactory;

    /**
     * @return HasMany<FotoGaleri, $this>
     */
    public function fotos(): HasMany
    {
        return $this->hasMany(FotoGaleri::class)->orderBy('urutan');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_album' => 'date',
        ];
    }
}
