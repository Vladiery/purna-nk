<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Anggota;
use App\Models\User;
use App\Support\IzinPanel;
use App\Support\WilayahAnggota;

class AnggotaPolicy
{
    /**
     * Determine whether the user can view the member directory.
     */
    public function viewAny(User $user): bool
    {
        return $this->canManageAll($user) || $this->canManageOwnWilayah($user);
    }

    /**
     * Determine whether the user can view the given member.
     */
    public function view(User $user, Anggota $anggota): bool
    {
        return $this->canManageWilayah($user, $anggota->wilayah);
    }

    /**
     * Determine whether the user can create members.
     */
    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can update the given member.
     */
    public function update(User $user, Anggota $anggota): bool
    {
        return $this->canManageWilayah($user, $anggota->wilayah);
    }

    /**
     * Determine whether the user can delete the given member.
     */
    public function delete(User $user, Anggota $anggota): bool
    {
        return $this->canManageWilayah($user, $anggota->wilayah);
    }

    /**
     * Determine whether the user can delete members in bulk.
     */
    public function deleteAny(User $user): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can import members from a spreadsheet.
     */
    public function import(User $user): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Tentukan apakah pengguna boleh mengelola anggota pada wilayah tertentu.
     */
    public function canManageWilayah(User $user, ?string $wilayah): bool
    {
        if ($this->canManageAll($user)) {
            return true;
        }

        $wilayahPengguna = $this->userWilayah($user);

        return $user->can(IzinPanel::KELOLA_ANGGOTA_WILAYAH)
            && $wilayahPengguna !== null
            && $wilayahPengguna === WilayahAnggota::normalize($wilayah);
    }

    /**
     * Wilayah yang membatasi pengguna, null bila boleh mengelola semua wilayah.
     */
    public function batasWilayah(User $user): ?string
    {
        return $this->canManageAll($user) ? null : $this->userWilayah($user);
    }

    /**
     * Wilayah yang melekat pada pengguna dalam label resmi.
     */
    public function userWilayah(User $user): ?string
    {
        return WilayahAnggota::normalize($user->wilayah);
    }

    /**
     * Pengguna dengan izin penuh atas seluruh wilayah.
     */
    private function canManageAll(User $user): bool
    {
        return $user->can(IzinPanel::KELOLA_ANGGOTA);
    }

    /**
     * Pengguna yang hanya boleh mengelola satu wilayah dan sudah memilikinya.
     */
    private function canManageOwnWilayah(User $user): bool
    {
        return $user->can(IzinPanel::KELOLA_ANGGOTA_WILAYAH)
            && $this->userWilayah($user) !== null;
    }
}
