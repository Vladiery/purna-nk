<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PengaturanAkunTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_account_settings(): void
    {
        $this->get(route('admin.pengaturan.akun.edit'))->assertRedirect(route('login'));
        $this->put(route('admin.pengaturan.akun.update'), [])->assertRedirect(route('login'));
    }

    public function test_pengelola_can_view_account_settings_page(): void
    {
        $pengelola = User::factory()->pengelola()->create([
            'name' => 'Pengelola Paguyuban',
            'email' => 'pengelola@purnanindya.id',
        ]);

        $response = $this->actingAs($pengelola)->get(route('admin.pengaturan.akun.edit'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Pengaturan/Akun')
            ->where('auth.user.name', 'Pengelola Paguyuban')
            ->where('auth.user.email', 'pengelola@purnanindya.id')
            ->where('auth.user.role', 'pengelola')
            ->where('auth.user.labelPeran', 'Pengelola')
        );
    }

    public function test_pengelola_can_change_own_password(): void
    {
        $pengelola = User::factory()->pengelola()->create(['name' => 'Pengelola Paguyuban']);
        $kataSandiBaru = 'KataSandiBaru123';

        $response = $this->actingAs($pengelola)->put(route('admin.pengaturan.akun.update'), [
            'password_lama' => 'password',
            'password' => $kataSandiBaru,
            'password_confirmation' => $kataSandiBaru,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success', 'Kata sandi berhasil diperbarui.');

        $pengelola->refresh();
        $this->assertTrue(Hash::check($kataSandiBaru, $pengelola->password));
        $this->assertFalse(Hash::check('password', $pengelola->password));

        $this->assertDatabaseHas('aktivitas_admins', [
            'user_id' => $pengelola->id,
            'aksi' => 'mengganti kata sandi',
            'target' => 'Pengelola Paguyuban',
        ]);
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $pengelola = User::factory()->pengelola()->create();
        $kataSandiBaru = 'KataSandiBaru123';

        $response = $this->actingAs($pengelola)->put(route('admin.pengaturan.akun.update'), [
            'password_lama' => 'kata-sandi-keliru',
            'password' => $kataSandiBaru,
            'password_confirmation' => $kataSandiBaru,
        ]);

        $response->assertSessionHasErrors(['password_lama' => 'Kata sandi saat ini tidak sesuai.']);

        $pengelola->refresh();
        $this->assertTrue(Hash::check('password', $pengelola->password));
        $this->assertDatabaseCount('aktivitas_admins', 0);
    }

    public function test_new_password_must_be_confirmed(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->put(route('admin.pengaturan.akun.update'), [
            'password_lama' => 'password',
            'password' => 'KataSandiBaru123',
            'password_confirmation' => 'KataSandiBaru124',
        ]);

        $response->assertSessionHasErrors(['password' => 'Konfirmasi kata sandi baru tidak cocok.']);

        $pengelola->refresh();
        $this->assertTrue(Hash::check('password', $pengelola->password));
    }

    public function test_new_password_must_be_at_least_eight_characters(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->put(route('admin.pengaturan.akun.update'), [
            'password_lama' => 'password',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ]);

        $response->assertSessionHasErrors(['password' => 'Kata sandi baru minimal 8 karakter.']);

        $pengelola->refresh();
        $this->assertTrue(Hash::check('password', $pengelola->password));
    }

    public function test_new_password_must_differ_from_current_password(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->put(route('admin.pengaturan.akun.update'), [
            'password_lama' => 'password',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['password' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.']);

        $pengelola->refresh();
        $this->assertTrue(Hash::check('password', $pengelola->password));
    }
}
