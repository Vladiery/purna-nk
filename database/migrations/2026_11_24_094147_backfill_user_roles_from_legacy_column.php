<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Salin peran dari kolom legacy users.role ke tabel Spatie.
     *
     * Migrasi ini berjalan sebelum kolom users.role dibuang agar instalasi lama
     * tidak kehilangan informasi peran. Peran dan izin dipastikan tersedia lebih
     * dulu karena baris tabel roles hanya dibuat oleh seeder, bukan migrasi.
     * Pengguna yang sudah memiliki peran Spatie tidak disentuh, dan peran yang
     * tidak dikenali hanya dilaporkan.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            return;
        }

        // Idempoten: membuat peran/izin yang belum ada beserta matriks izinnya.
        app(RolePermissionSeeder::class)->pastikanPeranDanIzin();

        $peranValid = array_keys(User::ROLES);
        $tabel = config('permission.table_names');
        $kolom = config('permission.column_names');
        $modelType = User::class;

        $idPeran = DB::table($tabel['roles'])
            ->whereIn('name', $peranValid)
            ->where('guard_name', 'web')
            ->pluck('id', 'name');

        $dilewati = [];

        DB::table('users')
            ->select(['id', 'email', 'role'])
            ->orderBy('id')
            ->chunkById(200, function ($pengguna) use ($idPeran, $tabel, $kolom, $modelType, &$dilewati): void {
                foreach ($pengguna as $baris) {
                    if ($baris->role === null || ! isset($idPeran[$baris->role])) {
                        $dilewati[] = $baris->email;

                        continue;
                    }

                    $sudahPunyaPeran = DB::table($tabel['model_has_roles'])
                        ->where('model_type', $modelType)
                        ->where($kolom['model_morph_key'], $baris->id)
                        ->exists();

                    if ($sudahPunyaPeran) {
                        continue;
                    }

                    $data = [
                        'role_id' => $idPeran[$baris->role],
                        'model_type' => $modelType,
                        $kolom['model_morph_key'] => $baris->id,
                    ];

                    if (config('permission.teams')) {
                        $data[$kolom['team_foreign_key']] = null;
                    }

                    DB::table($tabel['model_has_roles'])->insert($data);
                }
            });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($dilewati !== []) {
            Log::warning('Peran legacy tidak dikenali dan dilewati saat backfill: '.implode(', ', $dilewati));
        }
    }

    /**
     * Backfill tidak dibalik karena data peran tetap tersimpan di tabel Spatie.
     */
    public function down(): void
    {
        //
    }
};
