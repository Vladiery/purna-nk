<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\LayananBerkas;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => fn (): ?array => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'role' => $request->user()->primaryRoleName(),
                    'labelPeran' => User::ROLES[$request->user()->primaryRoleName()] ?? 'Pengelola',
                    'roles' => $request->user()->getRoleNames()->all(),
                    'permissions' => $request->user()->getAllPermissions()->pluck('name')->all(),
                ] : null,
            ],
            'flash' => fn (): array => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'penggunaBaru' => $request->session()->get('penggunaBaru'),
                'sandiSementara' => $request->session()->get('sandiSementara'),
            ],
            'siteSettings' => function (): array {
                try {
                    $pengaturan = SiteSetting::query()->first();
                    $data = array_merge(
                        SiteSetting::DEFAULTS,
                        array_filter($pengaturan?->only(array_keys(SiteSetting::DEFAULTS)) ?? [], fn (mixed $nilai): bool => $nilai !== null),
                    );
                    $gambarHero = $data['hero_image'];

                    if ($gambarHero && ! str_starts_with($gambarHero, '/')) {
                        $data['hero_image'] = LayananBerkas::url($gambarHero);
                    }

                    return $data;
                } catch (\Throwable) {
                    return SiteSetting::DEFAULTS;
                }
            },
        ];
    }
}
