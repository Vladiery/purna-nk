<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lingkungan yang otomatis membuang kolom legacy users.role.
     *
     * @var list<string>
     */
    private const LINGKUNGAN_DIBUANG = ['local', 'testing'];

    /**
     * Buang kolom legacy users.role karena Spatie Permission kini menjadi
     * satu-satunya sumber kebenaran peran.
     *
     * Kolom hanya dibuang di lingkungan lokal dan test. Untuk production,
     * jalankan langkah berikut secara manual:
     *
     * 1. Backup database, misalnya:
     *    pg_dump -Fc -h <host> -U <user> <database> > cadangan-sebelum-drop-role.dump
     * 2. Jalankan migrasi backfill; migrasi ini juga memastikan peran dan izin
     *    yang belum ada sudah dibuat sebelum memetakan kolom lama:
     *    php artisan migrate --force --path=database/migrations/2026_11_24_094147_backfill_user_roles_from_legacy_column.php
     * 3. Sinkronkan ulang matriks izin bila perlu:
     *    php artisan db:seed --class=RolePermissionSeeder --force
     * 4. Verifikasi tidak ada pengguna tanpa peran Spatie (daftar harus kosong):
     *    php artisan tinker --execute 'App\Models\User::doesntHave("roles")->pluck("email");'
     * 5. Deploy kode yang tidak lagi membaca users.role.
     * 6. Setelah verifikasi, buang kolomnya secara manual:
     *    ALTER TABLE users DROP COLUMN role;
     *    atau `php artisan tinker --execute 'Schema::table("users", fn ($t) => $t->dropColumn("role"));'`
     * 7. Bersihkan cache peran: php artisan permission:cache-reset
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            return;
        }

        if (! app()->environment(self::LINGKUNGAN_DIBUANG)) {
            return;
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }

    /**
     * Kembalikan kolom legacy sebagai nullable agar rollback tidak merusak data.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            return;
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 30)->nullable()->index();
        });
    }
};
