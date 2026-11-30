<?php

namespace Tests\Feature\Admin;

use App\Models\Anggota;
use App\Models\User;
use App\Support\WilayahAnggota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AnggotaAccessTest extends TestCase
{
    use RefreshDatabase;

    private const WILAYAH_SATU = WilayahAnggota::OPTIONS[0];

    private const WILAYAH_DUA = WilayahAnggota::OPTIONS[1];

    public function test_admin_sees_anggota_from_every_wilayah(): void
    {
        $admin = User::factory()->admin()->create();
        Anggota::factory()->count(2)->create(['wilayah' => self::WILAYAH_SATU]);
        Anggota::factory()->create(['wilayah' => self::WILAYAH_DUA]);

        $response = $this->actingAs($admin)->get(route('admin.anggota.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Anggota/Index')
            ->has('anggota', 3)
            ->where('counts.semua', 3)
            ->where('wilayahOptions', WilayahAnggota::OPTIONS)
        );
    }

    public function test_pengelola_cannot_access_anggota_module(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $this->actingAs($pengelola)
            ->get(route('admin.anggota.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_anggota_in_any_wilayah(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.anggota.store'), [
            'nomor_anggota' => 'A-9001',
            'nama' => 'Anggota Baru',
            'wilayah' => self::WILAYAH_DUA,
            'status' => 'aktif',
            'tampil_di_situs' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('anggotas', [
            'nomor_anggota' => 'A-9001',
            'wilayah' => self::WILAYAH_DUA,
        ]);
    }

    public function test_admin_can_update_anggota_in_any_wilayah(): void
    {
        $admin = User::factory()->admin()->create();
        $anggota = Anggota::factory()->create(['wilayah' => self::WILAYAH_DUA]);

        $response = $this->actingAs($admin)->put(route('admin.anggota.update', $anggota), [
            'nomor_anggota' => $anggota->nomor_anggota,
            'nama' => 'Nama Diperbarui',
            'wilayah' => self::WILAYAH_DUA,
            'status' => 'aktif',
            'tampil_di_situs' => true,
        ]);

        $response->assertRedirect();
        $this->assertSame('Nama Diperbarui', $anggota->fresh()->nama);
    }

    public function test_pengelola_cannot_update_anggota(): void
    {
        $pengelola = User::factory()->pengelola()->create();
        $anggota = Anggota::factory()->create([
            'wilayah' => self::WILAYAH_SATU,
            'nama' => 'Nama Asli',
        ]);

        $this->actingAs($pengelola)->put(route('admin.anggota.update', $anggota), [
            'nomor_anggota' => $anggota->nomor_anggota,
            'nama' => 'Nama Diubah',
            'wilayah' => self::WILAYAH_SATU,
            'status' => 'aktif',
            'tampil_di_situs' => true,
        ])->assertForbidden();

        $this->assertSame('Nama Asli', $anggota->fresh()->nama);
    }

    public function test_anggota_policy_allows_admin_only(): void
    {
        $anggota = Anggota::factory()->create(['wilayah' => self::WILAYAH_SATU]);

        $this->assertTrue(Gate::forUser(User::factory()->admin()->create())->allows('update', $anggota));
        $this->assertFalse(Gate::forUser(User::factory()->pengelola()->create())->allows('update', $anggota));
        $this->assertFalse(Gate::forUser(User::factory()->pengelola()->create())->allows('viewAny', Anggota::class));
    }
}
