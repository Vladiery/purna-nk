<?php

declare(strict_types=1);

namespace App\Support;

class IzinPanel
{
    public const KELOLA_BERITA = 'kelola berita';

    public const KELOLA_GALERI = 'kelola galeri';

    public const KELOLA_DOKUMEN = 'kelola dokumen';

    public const KELOLA_ANGGOTA = 'kelola anggota';

    public const KELOLA_ANGGOTA_WILAYAH = 'kelola anggota wilayah';

    public const KELOLA_PENGURUS = 'kelola pengurus';

    public const KELOLA_PENGATURAN = 'kelola pengaturan';

    /**
     * Seluruh izin panel yang dikelola Spatie.
     *
     * @return list<string>
     */
    public static function semua(): array
    {
        return [
            self::KELOLA_BERITA,
            self::KELOLA_GALERI,
            self::KELOLA_DOKUMEN,
            self::KELOLA_ANGGOTA,
            self::KELOLA_ANGGOTA_WILAYAH,
            self::KELOLA_PENGURUS,
            self::KELOLA_PENGATURAN,
        ];
    }
}
