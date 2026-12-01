<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PerbaruiKataSandiRequest;
use App\Models\AktivitasAdmin;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class PengaturanAkunController
{
    /**
     * Tampilkan halaman pengaturan akun milik pengguna yang sedang masuk.
     */
    public function edit(): InertiaResponse
    {
        return Inertia::render('Admin/Pengaturan/Akun');
    }

    /**
     * Perbarui kata sandi akun milik pengguna yang sedang masuk.
     */
    public function update(PerbaruiKataSandiRequest $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validated();

        $user->forceFill(['password' => $validated['password'], 'must_change_password' => false])->save();

        AktivitasAdmin::catat($user, 'mengganti kata sandi', $user->name);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
