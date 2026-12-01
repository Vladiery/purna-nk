<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'wilayah', 'is_active', 'must_change_password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public const ROLE_ADMIN = 'admin';

    public const ROLE_PENGELOLA = 'pengelola';

    public const ROLE_KOORDINATOR_WILAYAH = 'koordinator_wilayah';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_PENGELOLA => 'Pengelola',
        self::ROLE_KOORDINATOR_WILAYAH => 'Koordinator Wilayah',
    ];

    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    /**
     * Nama peran Spatie utama pengguna, null bila belum memiliki peran.
     */
    public function primaryRoleName(): ?string
    {
        return $this->getRoleNames()->first();
    }
}
