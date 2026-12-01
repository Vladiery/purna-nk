<?php

namespace Tests\Feature;

use App\Services\LayananBerkas;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LayananBerkasTest extends TestCase
{
    public function test_uploaded_image_is_saved_as_bounded_webp_with_thumbnail(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('photo.jpg', 2000, 1200);

        $url = app(LayananBerkas::class)->simpanGambar($image, 'berita');
        $path = str_replace('/storage/', '', (string) parse_url($url, PHP_URL_PATH));
        $thumbnailPath = 'berita/thumbnail/'.basename($path);

        Storage::disk('public')->assertExists($path);
        Storage::disk('public')->assertExists($thumbnailPath);
        $this->assertSame('webp', pathinfo($path, PATHINFO_EXTENSION));
        $this->assertLessThanOrEqual(1600, max(array_slice(getimagesize(Storage::disk('public')->path($path)), 0, 2)));
        $this->assertLessThanOrEqual(400, max(array_slice(getimagesize(Storage::disk('public')->path($thumbnailPath)), 0, 2)));
    }
}
