<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

#[Signature('admin:buat-akun-pertama')]
#[Description('Buat akun pengelola pertama untuk panel admin.')]
class BuatAkunPengelolaPertama extends Command
{
    public function handle(): int
    {
        if (User::query()->exists()) {
            $this->components->error('Akun pengguna sudah ada. Perintah ini hanya untuk membuat akun pengelola pertama.');

            return self::FAILURE;
        }

        if (! Role::query()->where('name', User::ROLE_ADMIN)->exists()) {
            $this->components->error('Peran [admin] belum tersedia. Jalankan php artisan db:seed --class=RolePermissionSeeder terlebih dahulu.');

            return self::FAILURE;
        }

        $name = $this->ask('Nama pengelola');
        $email = $this->ask('Email login');
        $password = $this->secret('Kata sandi (minimal 12 karakter)');
        $passwordConfirmation = $this->secret('Ulangi kata sandi');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $user->assignRole(User::ROLE_ADMIN);

        $this->components->info("Akun pengelola {$email} berhasil dibuat dengan peran Admin.");

        return self::SUCCESS;
    }
}
