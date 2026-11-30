<?php

namespace Tests\Feature\Admin;

use App\Models\AktivitasAdmin;
use App\Models\AlbumGaleri;
use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AktivitasAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_the_latest_admin_activities(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Uji']);
        $activity = AktivitasAdmin::query()->create([
            'user_id' => $admin->id,
            'aksi' => 'menerbitkan berita',
            'target' => 'Kabar Paguyuban',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Beranda')
                ->has('aktivitasTerakhir', 1, fn (Assert $activityPage) => $activityPage
                    ->where('id', $activity->id)
                    ->where('aksi', 'menerbitkan berita')
                    ->where('target', 'Kabar Paguyuban')
                    ->where('pengguna.name', 'Admin Uji')
                    ->etc()
                )
            );
    }

    public function test_publishing_news_records_the_admin_activity(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Uji']);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Kabar Paguyuban',
                'kategori' => 'Informasi',
                'isi' => 'Informasi terbaru untuk anggota paguyuban.',
                'tanggal' => '2026-11-12',
                'status' => 'terbit',
            ])
            ->assertRedirect(route('admin.berita.index'));

        $berita = Berita::query()->where('judul', 'Kabar Paguyuban')->firstOrFail();

        $this->assertDatabaseHas('aktivitas_admins', [
            'user_id' => $admin->id,
            'aksi' => 'menerbitkan berita',
            'target' => $berita->judul,
        ]);
    }

    public function test_creating_a_gallery_album_records_the_admin_activity(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Uji']);

        $this->actingAs($admin)
            ->post(route('admin.galeri.store'), [
                'judul' => 'Pertemuan Paguyuban',
                'kategori' => 'Kegiatan',
                'deskripsi' => 'Pertemuan anggota.',
                'tanggal_album' => '2026-11-12',
                'lokasi' => 'Pusat',
            ])
            ->assertRedirect();

        $album = AlbumGaleri::query()->where('judul', 'Pertemuan Paguyuban')->firstOrFail();

        $this->assertDatabaseHas('aktivitas_admins', [
            'user_id' => $admin->id,
            'aksi' => 'membuat album galeri',
            'target' => $album->judul,
        ]);
    }
}
