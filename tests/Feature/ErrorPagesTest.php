<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_404_page_is_rendered_in_indonesian(): void
    {
        $response = $this->get('/halaman-yang-tidak-ada-sama-sekali');

        $response->assertNotFound();
        $response->assertSee('Halaman Tidak Ditemukan');
        $response->assertSee('Kembali ke Beranda');
    }

    public function test_custom_403_page_is_rendered_for_forbidden_panel_route(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->get(route('admin.pengaturan.index'));

        $response->assertForbidden();
        $response->assertSee('Akses Dibatasi');
        $response->assertSee('Kembali ke Beranda');
    }
}
