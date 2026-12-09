<?php

namespace Tests\Feature\Admin;

use App\Models\Anggota;
use App\Models\User;
use App\Support\WilayahAnggota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnggotaEksporTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_filtered_anggota_as_xlsx(): void
    {
        $admin = User::factory()->admin()->create();
        Anggota::factory()->create([
            'nomor_anggota' => 'A-1001',
            'nama' => 'Budi Aktif',
            'status' => 'aktif',
            'wilayah' => WilayahAnggota::OPTIONS[0],
        ]);
        Anggota::factory()->create([
            'nomor_anggota' => 'A-1002',
            'nama' => 'Siti Nonaktif',
            'status' => 'nonaktif',
            'wilayah' => WilayahAnggota::OPTIONS[1],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.anggota.ekspor', [
            'status' => 'aktif',
        ]));

        $response->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $response->headers->get('Content-Type'),
        );
        $this->assertStringStartsWith('PK', (string) $response->getContent());
    }

    public function test_koordinator_wilayah_only_exports_members_in_their_wilayah(): void
    {
        $wilayahKorwil = WilayahAnggota::OPTIONS[0];
        $wilayahLain = WilayahAnggota::OPTIONS[1];

        $korwil = User::factory()->create(['wilayah' => $wilayahKorwil]);
        $korwil->assignRole(User::ROLE_KOORDINATOR_WILAYAH);
        Anggota::factory()->create([
            'nomor_anggota' => 'A-2001',
            'nama' => 'Anggota Wilayah Sendiri',
            'wilayah' => $wilayahKorwil,
        ]);
        Anggota::factory()->create([
            'nomor_anggota' => 'A-2002',
            'nama' => 'Anggota Wilayah Lain',
            'wilayah' => $wilayahLain,
        ]);

        $response = $this->actingAs($korwil)->get(route('admin.anggota.ekspor-csv'));

        $response->assertOk();
        $csv = (string) $response->getContent();
        $this->assertStringContainsString('Anggota Wilayah Sendiri', $csv);
        $this->assertStringNotContainsString('Anggota Wilayah Lain', $csv);
    }

    public function test_pengelola_cannot_export_anggota(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $this->actingAs($pengelola)
            ->get(route('admin.anggota.ekspor'))
            ->assertForbidden();
    }
}
