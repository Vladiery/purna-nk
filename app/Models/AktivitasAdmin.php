<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AktivitasAdmin extends Model
{
    protected $fillable = ['user_id', 'aksi', 'target'];

    /**
     * Catat satu aktivitas pengguna panel sebagai sumber tunggal log admin.
     */
    public static function catat(User $pengguna, string $aksi, string $target): self
    {
        return self::query()->create([
            'user_id' => $pengguna->id,
            'aksi' => $aksi,
            'target' => $target,
        ]);
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
