<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_pengaturan_or_pengguna(): void
    {
        $this->get(route('admin.pengaturan.index'))->assertRedirect(route('login'));
        $this->get(route('admin.pengguna.create'))->assertRedirect(route('login'));
    }

    public function test_admin_can_view_pengaturan_index(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.pengaturan.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Pengaturan/Index')
            ->has('daftarPengguna')
            ->has('roles')
        );
    }

    public function test_admin_can_view_tambah_pengguna_page(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.pengguna.create'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Pengguna/Create')
            ->has('roles')
            ->has('wilayahOptions')
        );
    }

    public function test_pengelola_cannot_manage_panel_users(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $this->actingAs($pengelola)
            ->get(route('admin.pengaturan.index'))
            ->assertForbidden();

        $this->actingAs($pengelola)
            ->get(route('admin.pengguna.create'))
            ->assertForbidden();
    }

    public function test_cannot_create_pengguna_with_invalid_data(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => '',
            'email' => 'bukan-email',
            'role' => 'invalid-role',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function peranYangDihapus(): array
    {
        return [
            'sekretariat' => ['sekretariat'],
            'keanggotaan' => ['keanggotaan'],
            'koordinator' => ['koordinator'],
        ];
    }

    #[DataProvider('peranYangDihapus')]
    public function test_role_that_no_longer_exists_is_rejected(string $peranLama): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Pengguna Lama',
            'email' => $peranLama.'@purnanindya.id',
            'role' => $peranLama,
            'password' => 'RahasiaKuat123',
            'password_confirmation' => 'RahasiaKuat123',
        ]);

        $response->assertSessionHasErrors(['role' => 'Peran pengguna tidak valid.']);
        $this->assertDatabaseMissing('users', ['email' => $peranLama.'@purnanindya.id']);
    }

    public function test_password_confirmation_must_match(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Bambang Sudarsono',
            'email' => 'bambang.sudarsono@purnanindya.id',
            'role' => 'pengelola',
            'password' => 'RahasiaKuat123',
            'password_confirmation' => 'RahasiaKuat124',
        ]);

        $response->assertSessionHasErrors(['password' => 'Konfirmasi kata sandi tidak cocok.']);
        $this->assertDatabaseMissing('users', ['email' => 'bambang.sudarsono@purnanindya.id']);
    }

    public function test_password_must_be_at_least_eight_characters(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Bambang Sudarsono',
            'email' => 'bambang.sudarsono@purnanindya.id',
            'role' => 'pengelola',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ]);

        $response->assertSessionHasErrors(['password' => 'Kata sandi minimal 8 karakter.']);
        $this->assertDatabaseMissing('users', ['email' => 'bambang.sudarsono@purnanindya.id']);
    }

    public function test_can_create_new_panel_user_successfully(): void
    {
        $admin = User::factory()->admin()->create();
        $password = 'RahasiaKuat123';

        $response = $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Bambang Sudarsono',
            'email' => 'bambang.sudarsono@purnanindya.id',
            'role' => 'pengelola',
            'password' => $password,
            'password_confirmation' => $password,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('penggunaBaru');

        $createdUser = User::where('email', 'bambang.sudarsono@purnanindya.id')->firstOrFail();

        $this->assertSame('Bambang Sudarsono', $createdUser->name);
        $this->assertTrue(Hash::check($password, $createdUser->password));
        $this->assertSame($password, session('penggunaBaru.password'));
        $this->assertSame(['pengelola'], $createdUser->getRoleNames()->all());

        $this->assertDatabaseHas('aktivitas_admins', [
            'user_id' => $admin->id,
            'aksi' => 'menambahkan pengguna panel',
            'target' => 'Bambang Sudarsono',
        ]);
    }

    public function test_created_pengelola_user_can_manage_content(): void
    {
        $admin = User::factory()->admin()->create();
        $password = 'RahasiaKuat123';

        $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Pengelola Baru',
            'email' => 'pengelola@purnanindya.id',
            'role' => 'pengelola',
            'password' => $password,
            'password_confirmation' => $password,
        ]);

        $createdUser = User::where('email', 'pengelola@purnanindya.id')->firstOrFail();

        $this->assertTrue($createdUser->hasRole('pengelola'));
        $this->assertTrue($createdUser->can('kelola berita'));
        $this->assertTrue($createdUser->can('kelola galeri'));
        $this->assertTrue($createdUser->can('kelola dokumen'));
        $this->assertFalse($createdUser->can('kelola anggota'));
        $this->assertFalse($createdUser->can('kelola pengaturan'));

        $this->actingAs($createdUser)->get(route('admin.dokumen.index'))->assertOk();
        $this->actingAs($createdUser)->get(route('admin.pengaturan.index'))->assertForbidden();
    }

    public function test_created_user_credentials_are_shared_as_flash_props(): void
    {
        $admin = User::factory()->admin()->create();
        $password = 'RahasiaKuat123';

        $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Bambang Sudarsono',
            'email' => 'bambang.sudarsono@purnanindya.id',
            'role' => 'pengelola',
            'password' => $password,
            'password_confirmation' => $password,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pengguna.create'));

        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Pengguna/Create')
            ->where('flash.success', 'Pengguna berhasil dibuat.')
            ->where('flash.penggunaBaru.email', 'bambang.sudarsono@purnanindya.id')
            ->where('flash.penggunaBaru.password', $password)
        );
    }

    public function test_users_table_no_longer_stores_role_column(): void
    {
        $this->assertFalse(Schema::hasColumn('users', 'role'));
    }

    public function test_pengaturan_lists_role_from_spatie(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->pengelola()->create(['email' => 'pengelola@purnanindya.id']);

        $response = $this->actingAs($admin)->get(route('admin.pengaturan.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('daftarPengguna', function ($pengguna): bool {
                $baris = collect($pengguna)->firstWhere('email', 'pengelola@purnanindya.id');

                return $baris !== null && $baris['role'] === 'pengelola';
            })
        );
    }
}
