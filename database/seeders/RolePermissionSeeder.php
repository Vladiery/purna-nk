<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\IzinPanel;
use Illuminate\Database\Seeder;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->pastikanPeranDanIzin();

        // Report users without a Spatie role, never grant admin implicitly
        $this->laporkanPenggunaTanpaPeran();
    }

    /**
     * Pastikan seluruh izin dan peran panel tersedia beserta matriks izinnya.
     *
     * Idempoten sehingga aman dipanggil dari seeder maupun dari migrasi
     * backfill yang membutuhkan baris peran sebelum memetakan kolom lama.
     */
    public function pastikanPeranDanIzin(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create permissions
        foreach (IzinPanel::semua() as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        // 2. Create roles and assign permissions
        $matriksIzin = $this->matriksIzin();

        foreach (User::ROLES as $namaPeran => $labelPeran) {
            if (! array_key_exists($namaPeran, $matriksIzin)) {
                throw new RuntimeException("Matriks izin untuk peran [{$namaPeran}] belum didefinisikan.");
            }

            Role::firstOrCreate(['name' => $namaPeran, 'guard_name' => 'web'])
                ->syncPermissions($matriksIzin[$namaPeran]);
        }
    }

    /**
     * Matriks izin per peran. Setiap kunci pada User::ROLES wajib tersedia.
     *
     * @return array<string, list<string>>
     */
    private function matriksIzin(): array
    {
        return [
            User::ROLE_ADMIN => IzinPanel::semua(),
            User::ROLE_PENGELOLA => [
                IzinPanel::KELOLA_BERITA,
                IzinPanel::KELOLA_GALERI,
                IzinPanel::KELOLA_DOKUMEN,
            ],
            User::ROLE_KOORDINATOR_WILAYAH => [
                IzinPanel::KELOLA_ANGGOTA_WILAYAH,
            ],
        ];
    }

    /**
     * Laporkan pengguna tanpa peran agar ditetapkan secara manual.
     */
    private function laporkanPenggunaTanpaPeran(): void
    {
        $penggunaTanpaPeran = User::query()
            ->doesntHave('roles')
            ->orderBy('email')
            ->pluck('email');

        foreach ($penggunaTanpaPeran as $email) {
            $this->command?->warn("Pengguna [{$email}] tidak memiliki peran; dilewati. Tetapkan peran secara manual.");
        }

        if ($penggunaTanpaPeran->isNotEmpty()) {
            $this->command?->info("{$penggunaTanpaPeran->count()} pengguna tanpa peran dilewati.");
        }
    }
}
