<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

class WilayahAnggota
{
    /** @var list<string> */
    public const OPTIONS = [
        'Wilayah I: Sumatera Bag. Utara',
        'Wilayah II: Sumatera Bag. Selatan',
        'Wilayah III: DKI - Banten - Jabar',
        'Wilayah IV: Jateng - DIY - Kalimantan',
        'Wilayah V: Jawa Timur',
        'Wilayah VI: Bali - Nusra',
        'Wilayah VII: Sulawesi - Maluku - Papua',
        'Pusat',
    ];

    /**
     * Normalize member region labels to the official form options.
     */
    public static function normalize(?string $wilayah, ?string $alamat = null): ?string
    {
        $wilayah = trim((string) $wilayah);
        if ($wilayah === '') {
            return null;
        }

        foreach (self::OPTIONS as $option) {
            if (Str::lower($wilayah) === Str::lower($option)) {
                return $option;
            }
        }

        $wilayahNormal = Str::lower(preg_replace('/[^a-z0-9]+/i', ' ', $wilayah) ?? '');
        $wilayahNormal = trim(preg_replace('/\s+/', ' ', $wilayahNormal) ?? '');

        if (str_contains($wilayahNormal, 'jabodetabek')
            && str_contains($wilayahNormal, 'banten')
            && (str_contains($wilayahNormal, 'jabar') || str_contains($wilayahNormal, 'jawa barat'))) {
            return self::OPTIONS[2];
        }

        if (str_contains($wilayahNormal, 'dki')
            && str_contains($wilayahNormal, 'banten')
            && str_contains($wilayahNormal, 'jabar')) {
            return self::OPTIONS[2];
        }

        if (str_contains($wilayahNormal, 'sumatra')
            && str_contains($wilayahNormal, 'utara')
            && str_contains($wilayahNormal, 'selatan')) {
            return self::wilayahSumatera($alamat);
        }

        if (in_array($wilayahNormal, ['sumatera', 'sumatra'], true)) {
            return self::wilayahSumatera($alamat);
        }

        if (str_contains($wilayahNormal, 'kalimantan') && str_contains($wilayahNormal, 'sulawesi')) {
            return self::wilayahKalimantanSulawesi($alamat);
        }

        if (str_contains($wilayahNormal, 'jawa timur')
            && (str_contains($wilayahNormal, 'bali') || str_contains($wilayahNormal, 'nusra') || str_contains($wilayahNormal, 'nusa tenggara'))) {
            $alamatNormal = Str::lower((string) $alamat);

            return preg_match('/\b(bali|denpasar|mataram|lombok|sumbawa|flores|kupang|ntb|ntt|nusra)\b/', $alamatNormal)
                ? self::OPTIONS[5]
                : self::OPTIONS[4];
        }

        $legacyMap = [
            'wilayah 1' => self::OPTIONS[0],
            'sumatera bag utara' => self::OPTIONS[0],
            'sumatra bag utara' => self::OPTIONS[0],
            'wilayah i sumatera bag utara' => self::OPTIONS[0],
            'wilayah 2' => self::OPTIONS[1],
            'sumatera bag selatan' => self::OPTIONS[1],
            'sumatra bag selatan' => self::OPTIONS[1],
            'wilayah ii sumatera bag selatan' => self::OPTIONS[1],
            'wilayah 3' => self::OPTIONS[2],
            'wilayah iii dki banten jabar' => self::OPTIONS[2],
            'wilayah i dki jakarta banten' => self::OPTIONS[2],
            'korwil i dki jakarta banten' => self::OPTIONS[2],
            'korwil ii jawa barat' => self::OPTIONS[2],
            'wilayah ii jawa barat' => self::OPTIONS[2],
            'dki banten jabar' => self::OPTIONS[2],
            'jabodetabek banten jabar' => self::OPTIONS[2],
            'wilayah jabodetabek banten jabar' => self::OPTIONS[2],
            'dki jakarta banten' => self::OPTIONS[2],
            'jabodetabek' => self::OPTIONS[2],
            'jawa barat' => self::OPTIONS[2],
            'wilayah 4' => self::OPTIONS[3],
            'korwil iii jawa tengah diy' => self::OPTIONS[3],
            'wilayah iii jawa tengah diy' => self::OPTIONS[3],
            'jawa tengah' => self::OPTIONS[3],
            'jawa tengah diy' => self::OPTIONS[3],
            'jateng diy kalimantan' => self::OPTIONS[3],
            'kalimantan' => self::OPTIONS[3],
            'wilayah 5' => self::OPTIONS[4],
            'korwil iv jawa timur bali nusa' => self::OPTIONS[4],
            'jawa timur' => self::OPTIONS[4],
            'wilayah 6' => self::OPTIONS[5],
            'bali nusra' => self::OPTIONS[5],
            'bali nusa tenggara' => self::OPTIONS[5],
            'wilayah vi bali nusra' => self::OPTIONS[5],
            'wilayah 7' => self::OPTIONS[6],
            'wilayah vii maluku papua' => self::OPTIONS[6],
            'korwil vii maluku papua' => self::OPTIONS[6],
            'sulawesi maluku papua' => self::OPTIONS[6],
            'sulawesi' => self::OPTIONS[6],
            'maluku' => self::OPTIONS[6],
            'papua' => self::OPTIONS[6],
        ];

        $wilayahLama = $legacyMap[Str::lower($wilayah)] ?? $legacyMap[$wilayahNormal] ?? null;

        if ($wilayahLama !== null) {
            return $wilayahLama;
        }

        if (str_contains($wilayahNormal, 'sumatera bag utara') || str_contains($wilayahNormal, 'sumatra bag utara')) {
            return self::OPTIONS[0];
        }

        if (str_contains($wilayahNormal, 'sumatera bag selatan') || str_contains($wilayahNormal, 'sumatra bag selatan')) {
            return self::OPTIONS[1];
        }

        if (str_contains($wilayahNormal, 'jateng') && str_contains($wilayahNormal, 'diy') && str_contains($wilayahNormal, 'kalimantan')) {
            return self::OPTIONS[3];
        }

        if (str_contains($wilayahNormal, 'sulawesi') && str_contains($wilayahNormal, 'maluku') && str_contains($wilayahNormal, 'papua')) {
            return self::OPTIONS[6];
        }

        if (str_contains($wilayahNormal, 'bali') && (str_contains($wilayahNormal, 'nusra') || str_contains($wilayahNormal, 'nusa tenggara'))) {
            return self::OPTIONS[5];
        }

        return null;
    }

    private static function wilayahSumatera(?string $alamat): ?string
    {
        $alamatNormal = Str::lower((string) $alamat);

        if (preg_match('/\b(jambi|palembang|bengkulu|lampung|banka|belitung|sumatera selatan|sumatra selatan)\b/', $alamatNormal)) {
            return self::OPTIONS[1];
        }

        if (preg_match('/\b(aceh|medan|binjai|riau|pekanbaru|dumai|padang|bukittinggi|sumatera utara|sumatra utara|sumatera barat|sumatra barat)\b/', $alamatNormal)) {
            return self::OPTIONS[0];
        }

        return null;
    }

    private static function wilayahKalimantanSulawesi(?string $alamat): ?string
    {
        $alamatNormal = Str::lower((string) $alamat);

        if (preg_match('/\b(sulawesi|makassar|manado|palu|kendari|gorontalo|mamuju|parepare)\b/', $alamatNormal)) {
            return self::OPTIONS[6];
        }

        if (str_contains($alamatNormal, 'kalimantan')) {
            return self::OPTIONS[3];
        }

        return null;
    }
}
