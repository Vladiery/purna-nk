<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SimpanHeroBerandaRequest;
use App\Http\Requests\Admin\SimpanKontakSitusRequest;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\LayananBerkas;
use App\Support\WilayahAnggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class PengaturanController
{
    public function __construct(private readonly LayananBerkas $berkas) {}

    /**
     * Display a listing of panel users / settings.
     */
    public function index(Request $request): InertiaResponse
    {
        $daftarPengguna = User::query()
            ->with('roles:id,name')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'wilayah', 'is_active', 'created_at'])
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->primaryRoleName(),
                'wilayah' => $user->wilayah,
                'is_active' => $user->is_active,
                'created_at' => $user->created_at,
            ])
            ->values();

        return Inertia::render('Admin/Pengaturan/Index', [
            'daftarPengguna' => $daftarPengguna,
            'roles' => User::ROLES,
            'wilayahOptions' => array_slice(WilayahAnggota::OPTIONS, 0, 7),
            'heroSettings' => $this->heroSettings(),
            'contactSettings' => $this->contactSettings(),
        ]);
    }

    public function updateContact(SimpanKontakSitusRequest $request): RedirectResponse
    {
        $pengaturan = SiteSetting::query()->firstOrCreate(['id' => 1], SiteSetting::DEFAULTS);
        $pengaturan->update($request->validated());

        return to_route('admin.pengaturan.index')->with('success', 'Kontak situs berhasil diperbarui.');
    }

    public function updateHero(SimpanHeroBerandaRequest $request): RedirectResponse
    {
        $pengaturan = SiteSetting::query()->firstOrCreate(['id' => 1], SiteSetting::DEFAULTS);
        $data = $request->validated();
        $gambarLama = $pengaturan->hero_image;

        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $this->berkas->simpanGambar($request->file('hero_image'), 'beranda-hero');
        } else {
            unset($data['hero_image']);
        }

        $pengaturan->update($data);

        if ($request->hasFile('hero_image') && $gambarLama) {
            $this->berkas->hapusBerkas($gambarLama);
        }

        return to_route('admin.pengaturan.index')->with('success', 'Hero beranda berhasil diperbarui.');
    }

    /** @return array<string, string|null> */
    private function heroSettings(): array
    {
        $pengaturan = SiteSetting::query()->first();
        $data = array_merge(
            SiteSetting::DEFAULTS,
            array_filter($pengaturan?->only(array_keys(SiteSetting::DEFAULTS)) ?? [], fn (mixed $nilai): bool => $nilai !== null),
        );
        $gambar = $data['hero_image'];

        return [
            'hero_label' => $data['hero_label'],
            'hero_title' => $data['hero_title'],
            'hero_text' => $data['hero_text'],
            'hero_button' => $data['hero_button'],
            'hero_href' => $data['hero_href'],
            'hero_image' => $gambar && ! str_starts_with($gambar, '/') ? LayananBerkas::url($gambar) : $gambar,
        ];
    }

    /** @return array{email: string, telepon: string, whatsapp: string, jam_layanan: string, alamat_sekretariat: string} */
    private function contactSettings(): array
    {
        $pengaturan = SiteSetting::query()->first();
        $data = array_merge(
            SiteSetting::DEFAULTS,
            array_filter($pengaturan?->only(array_keys(SiteSetting::DEFAULTS)) ?? [], fn (mixed $nilai): bool => $nilai !== null),
        );

        return [
            'email' => $data['email'],
            'telepon' => $data['telepon'],
            'whatsapp' => $data['whatsapp'],
            'jam_layanan' => $data['jam_layanan'],
            'alamat_sekretariat' => $data['alamat_sekretariat'],
        ];
    }
}
