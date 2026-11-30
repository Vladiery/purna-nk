<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LayananBerkas
{
    /**
     * Simpan gambar pada disk publik dan kembalikan URL publiknya.
     */
    public function simpanGambar(UploadedFile $berkas, string $folder): string
    {
        return Storage::disk('public')->url($this->simpanBerkas($berkas, $folder));
    }

    /**
     * Simpan berkas pada disk publik dan kembalikan path relatifnya.
     */
    public function simpanBerkas(UploadedFile $berkas, string $folder): string
    {
        return $berkas->store($folder, 'public');
    }

    /**
     * Hapus gambar yang tersimpan sebagai URL publik di dalam folder tertentu.
     */
    public function hapusGambar(?string $url, string $folder): void
    {
        $path = $url !== null ? parse_url($url, PHP_URL_PATH) : null;

        if (! is_string($path) || ! str_starts_with($path, '/storage/'.$folder.'/')) {
            return;
        }

        Storage::disk('public')->delete(Str::after($path, '/storage/'));
    }

    /**
     * Hapus berkas berdasarkan path relatif, dengan cadangan folder publik lama.
     */
    public function hapusBerkas(?string $path, ?string $folderLama = null): void
    {
        if ($path === null || $path === '') {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            $disk->delete($path);

            return;
        }

        if ($folderLama === null) {
            return;
        }

        $pathLama = public_path($folderLama.'/'.basename($path));

        if (is_file($pathLama)) {
            File::delete($pathLama);
        }
    }

    /**
     * URL publik untuk path relatif, null bila kosong.
     */
    public static function url(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}
