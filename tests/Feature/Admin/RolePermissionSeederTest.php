<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Support\IzinPanel;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_role_is_skipped_and_reported(): void
    {
        $tanpaPeran = User::factory()->create(['email' => 'tanpa.peran@purnanindya.id']);

        $this->artisan('db:seed', ['--class' => RolePermissionSeeder::class])
            ->expectsOutputToContain('tanpa.peran@purnanindya.id')
            ->assertSuccessful();

        $this->assertSame([], $tanpaPeran->fresh()->getRoleNames()->all());
    }

    public function test_seeder_assigns_content_permissions_to_pengelola_only(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $this->assertTrue($pengelola->can(IzinPanel::KELOLA_BERITA));
        $this->assertTrue($pengelola->can(IzinPanel::KELOLA_GALERI));
        $this->assertTrue($pengelola->can(IzinPanel::KELOLA_DOKUMEN));
        $this->assertFalse($pengelola->can(IzinPanel::KELOLA_ANGGOTA));
        $this->assertFalse($pengelola->can(IzinPanel::KELOLA_PENGURUS));
        $this->assertFalse($pengelola->can(IzinPanel::KELOLA_PENGATURAN));
    }

    public function test_pastikan_peran_dan_izin_recreates_missing_roles_and_permissions(): void
    {
        Role::query()->delete();
        Permission::query()->delete();

        app(RolePermissionSeeder::class)->pastikanPeranDanIzin();

        $this->assertEqualsCanonicalizing(array_keys(User::ROLES), Role::query()->pluck('name')->all());
        $this->assertEqualsCanonicalizing(IzinPanel::semua(), Permission::query()->pluck('name')->all());
        $this->assertTrue(
            Role::query()->where('name', User::ROLE_PENGELOLA)->firstOrFail()
                ->hasPermissionTo(IzinPanel::KELOLA_BERITA),
        );
    }
}
