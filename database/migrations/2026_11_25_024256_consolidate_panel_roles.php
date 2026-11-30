<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Konsolidasikan peran panel menjadi admin dan pengelola.
     *
     * Peran sekretariat diganti nama menjadi pengelola. Pengguna yang masih
     * memakai peran keanggotaan atau koordinator dipindahkan ke pengelola agar
     * tetap memiliki akses panel sebelum peran lamanya dihapus.
     */
    public function up(): void
    {
        $tabel = config('permission.table_names');
        $kolom = config('permission.column_names');
        $peranTersisa = array_keys(User::ROLES);

        $idPeran = DB::table($tabel['roles'])
            ->where('guard_name', 'web')
            ->pluck('id', 'name');

        $idPengelola = $idPeran[User::ROLE_PENGELOLA] ?? null;
        $idSekretariat = $idPeran['sekretariat'] ?? null;

        if ($idPengelola === null && $idSekretariat !== null) {
            DB::table($tabel['roles'])
                ->where('id', $idSekretariat)
                ->update([
                    'name' => User::ROLE_PENGELOLA,
                    'updated_at' => now(),
                ]);

            $idPengelola = $idSekretariat;
        } elseif ($idPengelola !== null && $idSekretariat !== null) {
            $this->pindahkanPeran($idSekretariat, $idPengelola, $tabel, $kolom);
            DB::table($tabel['roles'])->where('id', $idSekretariat)->delete();
        }

        if ($idPengelola === null) {
            $idPengelola = DB::table($tabel['roles'])->insertGetId([
                'name' => User::ROLE_PENGELOLA,
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach (['keanggotaan', 'koordinator'] as $namaPeranLama) {
            if (! isset($idPeran[$namaPeranLama])) {
                continue;
            }

            $this->pindahkanPeran($idPeran[$namaPeranLama], $idPengelola, $tabel, $kolom);
        }

        DB::table($tabel['roles'])
            ->where('guard_name', 'web')
            ->whereIn('name', ['sekretariat', 'keanggotaan', 'koordinator'])
            ->whereNotIn('name', $peranTersisa)
            ->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        app(RolePermissionSeeder::class)->pastikanPeranDanIzin();
    }

    /**
     * Pindahkan seluruh pemegang peran lama ke peran pengganti tanpa duplikasi.
     *
     * @param  array<string, string>  $tabel
     * @param  array<string, string>  $kolom
     */
    private function pindahkanPeran(int $idDari, int $idKe, array $tabel, array $kolom): void
    {
        $pemegangPeran = DB::table($tabel['model_has_roles'])
            ->where('role_id', $idDari)
            ->get();

        foreach ($pemegangPeran as $pivot) {
            $kunciModel = $pivot->{$kolom['model_morph_key']};

            $sudahMemilikiPeranBaru = DB::table($tabel['model_has_roles'])
                ->where('role_id', $idKe)
                ->where('model_type', $pivot->model_type)
                ->where($kolom['model_morph_key'], $kunciModel)
                ->exists();

            $queryPivot = DB::table($tabel['model_has_roles'])
                ->where('role_id', $idDari)
                ->where('model_type', $pivot->model_type)
                ->where($kolom['model_morph_key'], $kunciModel);

            if ($sudahMemilikiPeranBaru) {
                $queryPivot->delete();

                continue;
            }

            $queryPivot->update(['role_id' => $idKe]);
        }
    }

    /**
     * Kembalikan nama peran pengelola menjadi sekretariat dan buat kembali
     * peran lama tanpa memulihkan penugasan pengguna yang sudah dipindahkan.
     */
    public function down(): void
    {
        $tabel = config('permission.table_names');

        DB::table($tabel['roles'])
            ->where('guard_name', 'web')
            ->where('name', User::ROLE_PENGELOLA)
            ->update([
                'name' => 'sekretariat',
                'updated_at' => now(),
            ]);

        foreach ([
            'keanggotaan' => ['kelola anggota'],
            'koordinator' => ['kelola anggota wilayah'],
        ] as $namaPeran => $izinPeran) {
            $idPeran = DB::table($tabel['roles'])
                ->where('guard_name', 'web')
                ->where('name', $namaPeran)
                ->value('id');

            if ($idPeran === null) {
                $idPeran = DB::table($tabel['roles'])->insertGetId([
                    'name' => $namaPeran,
                    'guard_name' => 'web',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $idIzin = DB::table($tabel['permissions'])
                ->where('guard_name', 'web')
                ->whereIn('name', $izinPeran)
                ->pluck('id');

            foreach ($idIzin as $idPermission) {
                DB::table($tabel['role_has_permissions'])->insertOrIgnore([
                    'permission_id' => $idPermission,
                    'role_id' => $idPeran,
                ]);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
