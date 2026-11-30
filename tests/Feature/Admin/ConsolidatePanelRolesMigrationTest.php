<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Support\IzinPanel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ConsolidatePanelRolesMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_roles_are_merged_into_pengelola(): void
    {
        $peranSekretariat = Role::create(['name' => 'sekretariat', 'guard_name' => 'web']);
        $peranKeanggotaan = Role::create(['name' => 'keanggotaan', 'guard_name' => 'web']);
        $peranKoordinator = Role::create(['name' => 'koordinator', 'guard_name' => 'web']);

        $penggunaSekretariat = User::factory()->create(['email' => 'sekretariat@purnanindya.id']);
        $penggunaSekretariat->assignRole($peranSekretariat);

        $penggunaKeanggotaan = User::factory()->create(['email' => 'keanggotaan@purnanindya.id']);
        $penggunaKeanggotaan->assignRole($peranKeanggotaan);

        $penggunaKoordinator = User::factory()->create(['email' => 'koordinator@purnanindya.id']);
        $penggunaKoordinator->assignRole($peranKoordinator);

        $penggunaDuaPeran = User::factory()->create(['email' => 'dua-peran@purnanindya.id']);
        $penggunaDuaPeran->assignRole([$peranKeanggotaan, $peranKoordinator]);

        $migrasi = require database_path('migrations/2026_11_25_024256_consolidate_panel_roles.php');
        $migrasi->up();

        $this->assertEqualsCanonicalizing(
            array_keys(User::ROLES),
            Role::query()->pluck('name')->all(),
        );

        $this->assertSame(['pengelola'], $penggunaSekretariat->fresh()->getRoleNames()->all());
        $this->assertSame(['pengelola'], $penggunaKeanggotaan->fresh()->getRoleNames()->all());
        $this->assertSame(['pengelola'], $penggunaKoordinator->fresh()->getRoleNames()->all());
        $this->assertSame(['pengelola'], $penggunaDuaPeran->fresh()->getRoleNames()->all());

        $this->assertTrue($penggunaSekretariat->fresh()->can(IzinPanel::KELOLA_BERITA));
        $this->assertFalse($penggunaSekretariat->fresh()->can(IzinPanel::KELOLA_PENGATURAN));
    }
}
