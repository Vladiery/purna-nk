<?php

namespace Tests\Feature;

use App\Models\AktivitasAdmin;
use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediumPriorityFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_berita_renders_open_graph_meta_tags_for_link_previews(): void
    {
        $berita = Berita::query()->create([
            'judul' => 'Silaturahmi Akbar Purna Nindya 2026',
            'slug' => 'silaturahmi-akbar-purna-nindya-2026',
            'kategori' => 'Acara',
            'ringkasan' => 'Pertemuan tahunan keluarga besar purna bakti PT Nindya Karya.',
            'isi' => 'Isi berita lengkap pertemuan tahunan.',
            'gambar' => '/images/Pengukuhan.jpeg',
            'lokasi' => 'Jakarta',
            'nama_penulis' => 'Redaksi Purna Nindya',
            'jabatan_penulis' => 'Sekretariat',
            'inisial_penulis' => 'RP',
            'menit_baca' => 3,
            'status' => 'terbit',
            'diterbitkan_pada' => now(),
        ]);

        $response = $this->get(route('berita.show', $berita->slug));

        $response->assertOk();
        $response->assertSee('property="og:title" content="Silaturahmi Akbar Purna Nindya 2026', false);
        $response->assertSee('property="og:description" content="Pertemuan tahunan keluarga besar purna bakti PT Nindya Karya."', false);
        $response->assertSee('property="og:type" content="article"', false);
    }

    public function test_admin_can_view_and_filter_full_activity_log(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        $pengelola = User::factory()->pengelola()->create(['name' => 'Pengelola Konten']);

        AktivitasAdmin::catat($admin, 'menambahkan anggota', 'Budi Santoso');
        AktivitasAdmin::catat($pengelola, 'menerbitkan berita', 'Kabar Duka Wilayah III');

        $response = $this->actingAs($admin)->get(route('admin.aktivitas.index', [
            'q' => 'Kabar Duka',
        ]));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Aktivitas/Index')
            ->has('aktivitas.data', 1)
            ->where('aktivitas.data.0.target', 'Kabar Duka Wilayah III')
        );
    }

    public function test_pengelola_cannot_access_full_activity_log(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $this->actingAs($pengelola)
            ->get(route('admin.aktivitas.index'))
            ->assertForbidden();
    }
}
