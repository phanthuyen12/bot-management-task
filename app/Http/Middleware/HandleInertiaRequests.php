<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id'       => $request->user()->id,
                    'name'     => $request->user()->name,
                    'email'    => $request->user()->email,
                    'role'     => $request->user()->role,
                    'is_admin' => $request->user()->role === 'admin',
                    'ref_code' => $request->user()->ref_code,
                    'ref_link' => $request->user()->ref_link,
                    'telegram_key' => $request->user()->telegram_key,
                    'telegram_id' => $request->user()->telegram_id,
                    'telegram_username' => $request->user()->telegram_username,
                ] : null,
            ],
        ];
    }
}
