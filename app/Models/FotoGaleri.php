<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\FotoGaleriFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['album_galeri_id', 'nama_file', 'teks_alternatif', 'urutan'])]
class FotoGaleri extends Model
{
    /** @use HasFactory<FotoGaleriFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<AlbumGaleri, $this>
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(AlbumGaleri::class, 'album_galeri_id');
    }
}
