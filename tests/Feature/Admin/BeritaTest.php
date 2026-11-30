<?php

namespace Tests\Feature\Admin;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BeritaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_selected_news_and_images_in_batch(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $beritaDenganGambar = Berita::query()->create([
            'judul' => 'Berita Terpilih',
            'slug' => 'berita-terpilih',
            'kategori' => 'INFORMASI',
            'ringkasan' => 'Ringkasan berita terpilih.',
            'isi' => 'Isi berita terpilih.',
            'gambar' => '/storage/berita/terpilih.webp',
            'nama_penulis' => 'Admin',
            'status' => 'draft',
        ]);
        $beritaLain = Berita::query()->create([
            'judul' => 'Berita Lain',
            'slug' => 'berita-lain',
            'kategori' => 'INFORMASI',
            'ringkasan' => 'Ringkasan berita lain.',
            'isi' => 'Isi berita lain.',
            'nama_penulis' => 'Admin',
            'status' => 'draft',
        ]);
        Storage::disk('public')->put('berita/terpilih.webp', 'gambar');

        $response = $this->actingAs($admin)->delete(route('admin.berita.batch-destroy'), [
            'ids' => [$beritaDenganGambar->id],
        ]);

        $response->assertRedirect();
        $this->assertModelMissing($beritaDenganGambar);
        $this->assertModelExists($beritaLain);
        Storage::disk('public')->assertMissing('berita/terpilih.webp');
        $this->assertDatabaseHas('aktivitas_admins', [
            'user_id' => $admin->id,
            'aksi' => 'menghapus berita',
            'target' => 'Berita Terpilih',
        ]);
    }
}
