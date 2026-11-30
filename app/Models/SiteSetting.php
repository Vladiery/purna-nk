<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    public const DEFAULTS = [
        'whatsapp' => '6281234567890',
        'telepon' => '(021) 8093276',
        'email' => 'info@purnanindya.or.id',
        'jam_layanan' => 'Senin - Jumat, 08.30 - 16.30 WIB',
        'alamat_sekretariat' => 'Gedung Lama, lantai dasar, Gedung Nindya, Jakarta Timur',
        'hero_label' => 'SIAPA KITA',
        'hero_title' => 'Purna Bakti Nindya Karya',
        'hero_text' => 'Wadah silaturahmi keluarga besar mantan karyawan dan karyawati PT Nindya Karya.',
        'hero_button' => 'Kenali kami',
        'hero_href' => '/tentang-kami',
        'hero_image' => '/images/Pengukuhan.jpeg',
    ];

    protected $fillable = [
        'whatsapp',
        'telepon',
        'email',
        'jam_layanan',
        'alamat_sekretariat',
        'hero_label',
        'hero_title',
        'hero_text',
        'hero_button',
        'hero_href',
        'hero_image',
    ];
}
