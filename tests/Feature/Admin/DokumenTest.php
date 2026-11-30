<?php

namespace Tests\Feature\Admin;

use App\Models\Dokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DokumenTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_document_management_page(): void
    {
        $admin = User::factory()->admin()->create();
        $dokumen = Dokumen::query()->create([
            'judul' => 'Anggaran Dasar',
            'slug' => 'anggaran-dasar',
            'kategori' => 'ART',
            'nama_file' => 'anggaran-dasar.pdf',
            'format_file' => 'PDF',
            'ukuran_file' => 1200,
            'tanggal_dokumen' => '2026-01-02',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dokumen.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Dokumen/Index')
                ->has('dokumen.data', 1)
                ->where('dokumen.data.0.id', $dokumen->id)
                ->where('jumlahDokumen', 1)
            );
    }

    public function test_admin_can_upload_a_document(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create(['name' => 'Admin Uji']);

        $response = $this->actingAs($admin)->post(route('admin.dokumen.store'), [
            'judul' => 'Surat Keterangan Domisili',
            'kategori' => 'Legalitas',
            'nomor_dokumen' => '045/Kel/2026',
            'tanggal_dokumen' => '2026-01-02',
            'berlaku_sampai' => '2026-11-30',
            'deskripsi' => 'Surat keterangan domisili sekretariat.',
            'ditampilkan' => true,
            'berkas' => UploadedFile::fake()->createWithContent('domisili.pdf', "%PDF-1.4\nContoh berkas PDF\n%%EOF"),
        ]);

        $dokumen = Dokumen::query()->where('judul', 'Surat Keterangan Domisili')->firstOrFail();

        $response->assertRedirect(route('admin.dokumen.create'));
        $this->assertModelExists($dokumen);
        $this->assertSame('045/Kel/2026', $dokumen->nomor_dokumen);
        $this->assertSame($admin->id, $dokumen->user_id);
        Storage::disk('public')->assertExists($dokumen->nama_file);
        $this->assertDatabaseHas('aktivitas_admins', [
            'user_id' => $admin->id,
            'aksi' => 'mengunggah dokumen',
            'target' => 'Surat Keterangan Domisili',
        ]);
    }

    public function test_admin_can_change_document_visibility_and_hidden_documents_cannot_be_downloaded(): void
    {
        $admin = User::factory()->admin()->create();
        $dokumen = Dokumen::query()->create([
            'judul' => 'Panduan Anggota',
            'slug' => 'panduan-anggota',
            'kategori' => 'Panduan',
            'nama_file' => 'panduan-anggota.pdf',
            'format_file' => 'PDF',
            'ukuran_file' => 1200,
            'tanggal_dokumen' => '2026-01-02',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.dokumen.visibility', $dokumen), ['ditampilkan' => false])
            ->assertRedirect();

        $this->assertDatabaseHas('dokumens', ['id' => $dokumen->id, 'ditampilkan' => false]);
        $this->get(route('informasi.index'))->assertInertia(fn (Assert $page) => $page->has('dokumen', 0));
        $this->get(route('informasi.dokumen.unduh', $dokumen))->assertNotFound();
    }

    public function test_document_upload_requires_an_allowed_file(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.dokumen.create'))
            ->post(route('admin.dokumen.store'), [
                'judul' => 'Berkas Tidak Valid',
                'kategori' => 'ART',
                'tanggal_dokumen' => '2026-01-02',
                'ditampilkan' => true,
                'berkas' => UploadedFile::fake()->create('virus.exe', 10, 'application/octet-stream'),
            ])
            ->assertSessionHasErrors('berkas');

        $this->assertDatabaseMissing('dokumens', ['judul' => 'Berkas Tidak Valid']);
    }

    public function test_admin_can_update_document_metadata_without_reuploading_the_file(): void
    {
        $admin = User::factory()->admin()->create();
        $dokumen = Dokumen::query()->create([
            'judul' => 'Panduan Lama',
            'slug' => 'panduan-lama',
            'kategori' => 'Panduan',
            'nama_file' => 'panduan-lama.pdf',
            'format_file' => 'PDF',
            'ukuran_file' => 1200,
            'tanggal_dokumen' => '2026-01-02',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.dokumen.update', $dokumen), [
                'judul' => 'Panduan Anggota',
                'kategori' => 'ART',
                'nomor_dokumen' => 'ART-01',
                'tanggal_dokumen' => '2026-01-02',
                'berlaku_sampai' => '',
                'deskripsi' => 'Panduan terbaru.',
                'ditampilkan' => true,
            ])
            ->assertRedirect(route('admin.dokumen.edit', $dokumen));

        $this->assertDatabaseHas('dokumens', [
            'id' => $dokumen->id,
            'judul' => 'Panduan Anggota',
            'nomor_dokumen' => 'ART-01',
            'nama_file' => 'panduan-lama.pdf',
        ]);
    }

    public function test_public_download_increments_the_document_download_count(): void
    {
        Storage::fake('public');
        $dokumen = Dokumen::query()->create([
            'judul' => 'Panduan Anggota',
            'slug' => 'panduan-anggota-unduh',
            'kategori' => 'Panduan',
            'nama_file' => 'dokumen/panduan-anggota.pdf',
            'format_file' => 'PDF',
            'ukuran_file' => 1200,
            'tanggal_dokumen' => '2026-01-02',
        ]);
        Storage::disk('public')->put($dokumen->nama_file, "%PDF-1.4\nContoh berkas PDF\n%%EOF");

        $this->get(route('informasi.dokumen.unduh', $dokumen))->assertDownload('panduan-anggota.pdf');

        $this->assertDatabaseHas('dokumens', ['id' => $dokumen->id, 'jumlah_unduhan' => 1]);
    }

    public function test_admin_can_delete_a_document_and_its_uploaded_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $dokumen = Dokumen::query()->create([
            'judul' => 'Panduan Sementara',
            'slug' => 'panduan-sementara',
            'kategori' => 'Panduan',
            'nama_file' => 'dokumen/panduan-sementara.pdf',
            'format_file' => 'PDF',
            'ukuran_file' => 1200,
            'tanggal_dokumen' => '2026-01-02',
        ]);
        Storage::disk('public')->put($dokumen->nama_file, "%PDF-1.4\nContoh berkas PDF\n%%EOF");

        $this->actingAs($admin)
            ->delete(route('admin.dokumen.destroy', $dokumen))
            ->assertRedirect(route('admin.dokumen.index'));

        $this->assertModelMissing($dokumen);
        Storage::disk('public')->assertMissing('dokumen/panduan-sementara.pdf');
    }

    public function test_admin_can_delete_selected_documents_and_files_in_batch(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $dokumenTerpilih = Dokumen::query()->create([
            'judul' => 'Dokumen Terpilih',
            'slug' => 'dokumen-terpilih',
            'kategori' => 'Panduan',
            'nama_file' => 'dokumen/terpilih.pdf',
            'format_file' => 'PDF',
            'ukuran_file' => 1200,
            'tanggal_dokumen' => '2026-01-02',
        ]);
        $dokumenLain = Dokumen::query()->create([
            'judul' => 'Dokumen Lain',
            'slug' => 'dokumen-lain',
            'kategori' => 'Panduan',
            'nama_file' => 'dokumen/lain.pdf',
            'format_file' => 'PDF',
            'ukuran_file' => 1200,
            'tanggal_dokumen' => '2026-01-02',
        ]);
        Storage::disk('public')->put('dokumen/terpilih.pdf', 'berkas');
        Storage::disk('public')->put('dokumen/lain.pdf', 'berkas');

        $response = $this->actingAs($admin)->delete(route('admin.dokumen.batch-destroy'), [
            'ids' => [$dokumenTerpilih->id],
        ]);

        $response->assertRedirect();
        $this->assertModelMissing($dokumenTerpilih);
        $this->assertModelExists($dokumenLain);
        Storage::disk('public')->assertMissing('dokumen/terpilih.pdf');
        Storage::disk('public')->assertExists('dokumen/lain.pdf');
        $this->assertDatabaseHas('aktivitas_admins', [
            'user_id' => $admin->id,
            'aksi' => 'menghapus dokumen',
            'target' => 'Dokumen Terpilih',
        ]);
    }
}
