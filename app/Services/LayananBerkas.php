<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class LayananBerkas
{
    /**
     * Simpan gambar pada disk publik dan kembalikan URL publiknya.
     */
    public function simpanGambar(UploadedFile $berkas, string $folder): string
    {
        $namaDasar = (string) Str::uuid();
        $disk = Storage::disk('public');
        $disk->put($folder.'/'.$namaDasar.'.webp', $this->ubahKeWebp($berkas, 1600, 82));
        $disk->put($folder.'/thumbnail/'.$namaDasar.'.webp', $this->ubahKeWebp($berkas, 400, 78));

        return $disk->url($folder.'/'.$namaDasar.'.webp');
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

        $lokasi = Str::after($path, '/storage/');
        Storage::disk('public')->delete($lokasi);
        Storage::disk('public')->delete($this->jalurThumbnail($lokasi));
    }

    /**
     * Hapus berkas berdasarkan path relatif, dengan cadangan folder publik lama.
     */
    public function hapusBerkas(?string $path, ?string $folderLama = null): void
    {
        if ($path === null || $path === '') {
            return;
        }

        $pathUrl = parse_url($path, PHP_URL_PATH);
        if (is_string($pathUrl) && str_starts_with($pathUrl, '/storage/')) {
            $path = Str::after($pathUrl, '/storage/');
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            $disk->delete($path);
            $disk->delete($this->jalurThumbnail($path));

            return;
        }

        if ($folderLama === null) {
            return;
        }

        $pathLama = public_path($folderLama.'/'.basename($path));

        if (is_file($pathLama)) {
            File::delete($pathLama);
        }

        $thumbnailLama = public_path($folderLama.'/thumbnail/'.basename($path));
        if (is_file($thumbnailLama)) {
            File::delete($thumbnailLama);
        }
    }

    /**
     * URL publik untuk path relatif, null bila kosong.
     */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, '/') || filter_var($path, FILTER_VALIDATE_URL)
            ? $path
            : Storage::disk('public')->url($path);
    }

    private function jalurThumbnail(string $path): string
    {
        return dirname($path).'/thumbnail/'.basename($path);
    }

    private function ubahKeWebp(UploadedFile $berkas, int $batasDimensi, int $kualitas): string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            throw new RuntimeException('Pemrosesan gambar membutuhkan ekstensi GD dengan dukungan WebP.');
        }

        $gambarAsli = @imagecreatefromstring((string) file_get_contents($berkas->getRealPath()));

        if ($gambarAsli === false) {
            throw new RuntimeException('Gambar tidak dapat diproses.');
        }

        $gambarAsli = $this->terapkanOrientasi($gambarAsli, $berkas);
        $lebarAsli = imagesx($gambarAsli);
        $tinggiAsli = imagesy($gambarAsli);
        $skala = min(1, $batasDimensi / max($lebarAsli, $tinggiAsli));
        $lebarBaru = max(1, (int) round($lebarAsli * $skala));
        $tinggiBaru = max(1, (int) round($tinggiAsli * $skala));
        $gambarBaru = imagecreatetruecolor($lebarBaru, $tinggiBaru);

        imagealphablending($gambarBaru, false);
        imagesavealpha($gambarBaru, true);
        imagefill($gambarBaru, 0, 0, imagecolorallocatealpha($gambarBaru, 0, 0, 0, 127));
        imagecopyresampled($gambarBaru, $gambarAsli, 0, 0, 0, 0, $lebarBaru, $tinggiBaru, $lebarAsli, $tinggiAsli);

        ob_start();
        $berhasil = imagewebp($gambarBaru, null, $kualitas);
        $isiWebp = ob_get_clean();
        imagedestroy($gambarAsli);
        imagedestroy($gambarBaru);

        if (! $berhasil || ! is_string($isiWebp)) {
            throw new RuntimeException('Gambar WebP tidak dapat dibuat.');
        }

        return $isiWebp;
    }

    private function terapkanOrientasi(\GdImage $gambar, UploadedFile $berkas): \GdImage
    {
        if (! function_exists('exif_read_data') || $berkas->getMimeType() !== 'image/jpeg') {
            return $gambar;
        }

        $metadata = @exif_read_data($berkas->getRealPath());
        $orientasi = $metadata['Orientation'] ?? 1;

        if ($orientasi === 2) {
            imageflip($gambar, IMG_FLIP_HORIZONTAL);
        } elseif ($orientasi === 3) {
            $gambar = imagerotate($gambar, 180, 0);
        } elseif ($orientasi === 4) {
            imageflip($gambar, IMG_FLIP_VERTICAL);
        } elseif ($orientasi === 5) {
            imageflip($gambar, IMG_FLIP_HORIZONTAL);
            $gambar = imagerotate($gambar, -90, 0);
        } elseif ($orientasi === 6) {
            $gambar = imagerotate($gambar, -90, 0);
        } elseif ($orientasi === 7) {
            imageflip($gambar, IMG_FLIP_HORIZONTAL);
            $gambar = imagerotate($gambar, 90, 0);
        } elseif ($orientasi === 8) {
            $gambar = imagerotate($gambar, 90, 0);
        }

        return $gambar;
    }
}
