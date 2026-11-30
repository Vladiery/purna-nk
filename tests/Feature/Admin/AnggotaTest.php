<?php

namespace Tests\Feature\Admin;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AnggotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_anggota_index(): void
    {
        $response = $this->get(route('admin.anggota.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_view_anggota_index(): void
    {
        $user = User::factory()->admin()->create();
        Anggota::factory()->count(10)->create();

        $response = $this->actingAs($user)->get(route('admin.anggota.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Anggota/Index')
            ->has('anggota')
            ->has('counts')
        );
    }

    public function test_admin_can_create_anggota_with_wilayah_and_alamat_without_join_date(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->post(route('admin.anggota.store'), [
            'nomor_anggota' => 'A-0350',
            'nama' => 'Anggota Contoh',
            'wilayah' => 'Wilayah VII: Sulawesi - Maluku - Papua',
            'alamat' => 'Jl. Merdeka No. 10, Bandung',
            'status' => 'aktif',
            'tampil_di_situs' => false,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('anggotas', [
            'nomor_anggota' => 'A-0350',
            'wilayah' => 'Wilayah VII: Sulawesi - Maluku - Papua',
            'alamat' => 'Jl. Merdeka No. 10, Bandung',
        ]);
        $this->assertTrue(Schema::hasColumn('anggotas', 'wilayah'));
        $this->assertFalse(Schema::hasColumn('anggotas', 'tanggal_bergabung'));
    }

    public function test_admin_can_toggle_visibility_di_situs(): void
    {
        $user = User::factory()->admin()->create();
        $anggota = Anggota::factory()->create([
            'status' => 'aktif',
            'tampil_di_situs' => false,
        ]);

        $response = $this->actingAs($user)->patch(route('admin.anggota.toggle-di-situs', $anggota));

        $response->assertRedirect();
        $this->assertTrue($anggota->fresh()->tampil_di_situs);
    }

    public function test_admin_can_delete_selected_anggota_in_batch(): void
    {
        $user = User::factory()->admin()->create();
        $anggotaTerhapus = Anggota::factory()->count(2)->create();
        $anggotaDipertahankan = Anggota::factory()->create();

        $response = $this->actingAs($user)->delete(route('admin.anggota.batch-destroy'), [
            'ids' => $anggotaTerhapus->pluck('id')->all(),
        ]);

        $response->assertRedirect();
        foreach ($anggotaTerhapus as $anggota) {
            $this->assertDatabaseMissing('anggotas', ['id' => $anggota->id]);
        }
        $this->assertDatabaseHas('anggotas', ['id' => $anggotaDipertahankan->id]);
    }

    public function test_batch_delete_rejects_unknown_ids_without_deleting_any_anggota(): void
    {
        $user = User::factory()->admin()->create();
        $anggota = Anggota::factory()->create();

        $response = $this->actingAs($user)->delete(route('admin.anggota.batch-destroy'), [
            'ids' => [$anggota->id, 999999],
        ]);

        $response->assertSessionHasErrors('ids.1');
        $this->assertDatabaseHas('anggotas', ['id' => $anggota->id]);
    }

    public function test_admin_can_download_import_template(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->get(route('admin.anggota.unduh-templat'));

        $response->assertOk();
        $response->assertHeader('content-disposition', 'attachment; filename="templat-impor-anggota-purna-nindya.xlsx"');
        $this->assertStringStartsWith('PK', $response->getContent());
    }

    public function test_admin_can_download_csv_template_with_member_table_columns(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->get(route('admin.anggota.unduh-templat-csv'));

        $response->assertOk();
        $response->assertHeader('content-disposition', 'attachment; filename="templat-impor-anggota-purna-nindya.csv"');
        $this->assertStringContainsString('NO,"NO ANGG",NAMA,ALAMAT,"NO HP",WILAYAH', $response->getContent());
    }

    public function test_admin_can_preview_import(): void
    {
        $user = User::factory()->admin()->create();

        $csvContent = "NO;KODE WIL;NO. ANGG;NAMA;WILAYAH;ALAMAT;NO HP;TANGGAL BERGABUNG\n";
        $csvContent .= "1;C00;A-0250;Contoh Nama Anggota;Jabodetabek;\"Jalan Mawar 1, Bandung\";0812-3456-7890;2026-01-15\n";
        $csvContent .= "2;C50;A-0251;Siti Aminah;Jawa Barat;\"Jalan Melati 2, Bogor\";0813-9876-5432;2026-02-10\n";

        $file = UploadedFile::fake()->createWithContent('anggota.csv', $csvContent);

        $response = $this->actingAs($user)->post(route('admin.anggota.pratinjau-impor'), [
            'berkas' => $file,
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'total_baris',
            'siap_diimpor',
            'diperbarui',
            'perlu_diperbaiki',
            'preview',
            'data_valid',
        ]);
        $response->assertJsonPath('total_baris', 2);
        $response->assertJsonPath('siap_diimpor', 2);
        $response->assertJsonPath('data_valid.0.tampil_di_situs', null);
        $response->assertJsonPath('data_valid.0.alamat', 'Jalan Mawar 1, Bandung');
        $response->assertJsonPath('data_valid.0.wilayah', 'Wilayah III: DKI - Banten - Jabar');
    }

    public function test_csv_import_without_di_situs_column_preserves_existing_visibility(): void
    {
        $user = User::factory()->admin()->create();
        $anggota = Anggota::factory()->create([
            'nomor_anggota' => 'A-0250',
            'tampil_di_situs' => true,
        ]);
        $csvContent = "no_anggota,nama,alamat,telepon,status\n";
        $csvContent .= "A-0250,Contoh Nama Anggota,Jalan Mawar 1,0812-3456-7890,aktif\n";

        $response = $this->actingAs($user)->post(route('admin.anggota.impor'), [
            'berkas' => UploadedFile::fake()->createWithContent('anggota.csv', $csvContent),
        ]);

        $response->assertRedirect(route('admin.anggota.index'));
        $this->assertTrue($anggota->fresh()->tampil_di_situs);
        $this->assertDatabaseHas('anggotas', [
            'nomor_anggota' => 'A-0250',
            'nama' => 'Contoh Nama Anggota',
            'alamat' => 'Jalan Mawar 1',
            'tampil_di_situs' => true,
        ]);
    }

    public function test_admin_cannot_import_unsupported_xls_file(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->post(route('admin.anggota.pratinjau-impor'), [
            'berkas' => UploadedFile::fake()->createWithContent('anggota.xls', 'legacy Excel file'),
        ]);

        $response->assertSessionHasErrors('berkas');
    }
}
