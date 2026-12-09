<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PerbaruiPenggunaPanelRequest;
use App\Http\Requests\Admin\SimpanPenggunaPanelRequest;
use App\Models\AktivitasAdmin;
use App\Models\User;
use App\Support\WilayahAnggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class PenggunaPanelController
{
    /**
     * Show the user creation form.
     */
    public function create(Request $request): InertiaResponse
    {
        return Inertia::render('Admin/Pengguna/Create', [
            'roles' => User::ROLES,
            'wilayahOptions' => array_slice(WilayahAnggota::OPTIONS, 0, 7),
        ]);
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(SimpanPenggunaPanelRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $plainPassword = $validated['password'];

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($plainPassword),
            'wilayah' => $validated['role'] === User::ROLE_KOORDINATOR_WILAYAH ? $validated['wilayah'] : null,
            'must_change_password' => true,
        ]);

        // Spatie Permission adalah satu-satunya sumber peran pengguna panel.
        $user->syncRoles([$validated['role']]);

        AktivitasAdmin::catat($request->user(), 'menambahkan pengguna panel', $user->name);

        return back()->with([
            'success' => 'Pengguna berhasil dibuat.',
            'penggunaBaru' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $validated['role'],
                'wilayah' => $user->wilayah,
                'password' => $plainPassword,
            ],
        ]);
    }

    /**
     * Update an existing panel user's profile and role.
     */
    public function update(PerbaruiPenggunaPanelRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        abort_if(
            $request->user()->is($user) && $validated['role'] !== User::ROLE_ADMIN,
            422,
            'Akun sendiri tidak dapat diturunkan dari peran Admin.',
        );

        if ($user->hasRole(User::ROLE_ADMIN) && $validated['role'] !== User::ROLE_ADMIN) {
            abort_if(
                $this->adalahAdminAktifTerakhir($user),
                422,
                'Minimal harus ada satu admin aktif.',
            );
        }

        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'wilayah' => $validated['role'] === User::ROLE_KOORDINATOR_WILAYAH ? $validated['wilayah'] : null,
        ])->save();

        $user->syncRoles([$validated['role']]);

        AktivitasAdmin::catat($request->user(), 'memperbarui pengguna panel', $user->name);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Delete a panel user.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'Akun sendiri tidak dapat dihapus.');

        if ($user->hasRole(User::ROLE_ADMIN) && $user->is_active) {
            abort_if(
                $this->adalahAdminAktifTerakhir($user),
                422,
                'Minimal harus ada satu admin aktif.',
            );
        }

        $nama = $user->name;
        $this->invalidateSessions($user);
        $user->delete();

        AktivitasAdmin::catat($request->user(), 'menghapus pengguna panel', $nama);

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    private function adalahAdminAktifTerakhir(User $user): bool
    {
        return User::role(User::ROLE_ADMIN)
            ->where('is_active', true)
            ->whereKeyNot($user->id)
            ->doesntExist();
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'Akun sendiri tidak dapat dinonaktifkan.');

        $user->forceFill(['is_active' => ! $user->is_active])->save();

        if (! $user->is_active) {
            $this->invalidateSessions($user);
        }

        AktivitasAdmin::catat($request->user(), $user->is_active ? 'mengaktifkan pengguna panel' : 'menonaktifkan pengguna panel', $user->name);

        return back()->with('success', $user->is_active ? 'Pengguna berhasil diaktifkan.' : 'Pengguna berhasil dinonaktifkan.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'Gunakan pengaturan akun untuk mengganti kata sandi sendiri.');

        $temporaryPassword = Str::password(16);
        $user->forceFill([
            'password' => $temporaryPassword,
            'must_change_password' => true,
            'remember_token' => Str::random(60),
        ])->save();
        $this->invalidateSessions($user);

        AktivitasAdmin::catat($request->user(), 'mereset kata sandi pengguna panel', $user->name);

        return back()->with([
            'success' => 'Kata sandi sementara berhasil dibuat.',
            'sandiSementara' => ['name' => $user->name, 'email' => $user->email, 'password' => $temporaryPassword],
        ]);
    }

    private function invalidateSessions(User $user): void
    {
        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }
    }
}
