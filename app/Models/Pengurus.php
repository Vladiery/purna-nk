<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengurus extends Model
{
    public const KELOMPOK = [
        'inti' => 'Pengurus inti',
        'sekretaris' => 'Sekretaris',
        'bendahara' => 'Bendahara',
        'staf_khusus' => 'Staf khusus',
        'koordinator_wilayah' => 'Koordinator wilayah',
        'bidang' => 'Bidang',
        'dewan_penasihat' => 'Dewan penasihat',
        'dewan_pembina' => 'Dewan pembina',
    ];

    protected $table = 'pengurus';

    protected $fillable = [
        'nama',
        'inisial',
        'kelompok',
        'jabatan',
        'wilayah',
        'bidang',
        'periode',
        'anggota_id',
        'foto',
        'urutan',
        'ditampilkan',
    ];

    protected function casts(): array
    {
        return [
            'ditampilkan' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }
}
