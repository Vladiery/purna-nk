<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SimpanPenggunaPanelRequest;
use App\Models\AktivitasAdmin;
use App\Models\User;
use App\Support\WilayahAnggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
}
