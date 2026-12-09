<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\AktivitasAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class AktivitasAdminController
{
    /**
     * Menampilkan riwayat aktivitas admin secara lengkap dengan pencarian dan filter.
     */
    public function index(Request $request): InertiaResponse
    {
        $kataKunci = trim((string) $request->query('q', ''));
        $userId = $request->query('user_id');
        $userIdValid = is_numeric($userId) ? (int) $userId : null;

        $aktivitas = AktivitasAdmin::query()
            ->with('pengguna:id,name,email')
            ->when($userIdValid !== null, fn ($query) => $query->where('user_id', $userIdValid))
            ->when($kataKunci !== '', function ($query) use ($kataKunci): void {
                $pola = '%'.mb_strtolower($kataKunci).'%';

                $query->where(function ($subQuery) use ($pola): void {
                    $subQuery
                        ->whereRaw('LOWER(aksi) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(target) LIKE ?', [$pola])
                        ->orWhereHas('pengguna', fn ($userQuery) => $userQuery->whereRaw('LOWER(name) LIKE ?', [$pola]));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $daftarPengguna = User::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('Admin/Aktivitas/Index', [
            'aktivitas' => $aktivitas,
            'daftarPengguna' => $daftarPengguna,
            'filters' => [
                'q' => $kataKunci,
                'user_id' => $userIdValid ? (string) $userIdValid : '',
            ],
        ]);
    }
}
