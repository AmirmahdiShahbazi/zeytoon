<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RestaurantSettingsRequest;
use App\Models\RestaurantSetting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function __construct(private readonly ImageUploadService $uploader)
    {
    }

    public function edit(): Response
    {
        $settings = RestaurantSetting::current();

        return Inertia::render('Admin/Settings', [
            'settings' => [
                'restaurant_name' => $settings->restaurant_name,
                'tagline' => $settings->tagline,
                'phone' => $settings->phone,
                'email' => $settings->email,
                'address' => $settings->address,
                'opening_hours' => $settings->opening_hours,
                'map_url' => $settings->map_url,
                'social_links' => $settings->social_links ?? ['instagram' => '', 'telegram' => ''],
                'primary_color' => $settings->primary_color ?? '#293D2F',
                'secondary_color' => $settings->secondary_color ?? '#C87955',
                'background_color' => $settings->background_color ?? '#F7F5EF',
                'hero_title' => $settings->hero_title,
                'hero_description' => $settings->hero_description,
                'about_title' => $settings->about_title,
                'about_description' => $settings->about_description,
                'logo_url' => $settings->logo_url,
                'hero_image_url' => $settings->hero_image_url,
                'about_image_url' => $settings->about_image_url,
            ],
        ]);
    }

    public function update(RestaurantSettingsRequest $request): RedirectResponse
    {
        $settings = RestaurantSetting::query()->firstOrCreate(['id' => 1]);
        $data = $request->safe()->except([
            'logo',
            'hero_image',
            'about_image',
            'remove_logo',
            'remove_hero_image',
            'remove_about_image',
        ]);

        foreach (['logo', 'hero_image', 'about_image'] as $field) {
            if ($request->boolean("remove_{$field}")) {
                $this->uploader->delete($settings->{$field});
                $data[$field] = null;
            }

            if ($request->hasFile($field)) {
                $data[$field] = $this->uploader->upload(
                    $request->file($field),
                    'branding',
                    $settings->{$field}
                );
            }
        }

        $settings->update($data);

        return back()->with('success', 'تنظیمات و ظاهر وب‌سایت با موفقیت ذخیره شد.');
    }
}