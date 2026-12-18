<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\RestaurantSetting;
use Illuminate\Support\Facades\Schema;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }



    public function share(Request $request): array
    {
        $settings = Schema::hasTable('restaurant_settings')
            ? RestaurantSetting::current()
            : null;

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'username' => $request->user()->username,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'reservation_summary' => fn () => $request->session()->get('reservation_summary'),
            ],
            'branding' => [
                'restaurant_name' => $settings?->restaurant_name ?? 'رستوران بهارنارنج',
                'logo' => $settings?->logo_url,
                'primary_color' => $settings?->primary_color ?? '#293D2F',
                'secondary_color' => $settings?->secondary_color ?? '#C87955',
                'background_color' => $settings?->background_color ?? '#F7F5EF',
            ],
            'demo_mode' => config('zeytoon.demo_mode'),
        ];
    }
}