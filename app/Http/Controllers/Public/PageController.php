<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\RestaurantSetting;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        $settings = $this->formatSettings(RestaurantSetting::current());

        $categories = MenuCategory::active()->ordered()->get(['id', 'name', 'description']);

        $menuItems = MenuItem::with('category:id,name')
            ->whereHas('category', fn ($q) => $q->active())
            ->ordered()
            ->get()
            ->map(fn ($item) => $this->formatMenuItem($item));

        $featuredDishes = $menuItems->where('is_featured', true)->values();

        $galleryImages = GalleryImage::active()
            ->home()
            ->ordered()
            ->take(6)
            ->get()
            ->map(fn ($img) => $this->formatGallery($img));

        return Inertia::render('Public/Home', [
            'settings' => $settings,
            'featuredDishes' => $featuredDishes,
            'categories' => $categories,
            'menuItems' => $menuItems,
            'galleryImages' => $galleryImages,
        ]);
    }

    public function menu(): Response
    {
        $settings = $this->formatSettings(RestaurantSetting::current());
        $categories = MenuCategory::active()->ordered()->get(['id', 'name', 'description']);
        $menuItems = MenuItem::whereHas('category', fn ($q) => $q->active())
            ->ordered()
            ->get()
            ->map(fn ($item) => $this->formatMenuItem($item));

        return Inertia::render('Public/Menu', compact('settings', 'categories', 'menuItems'));
    }

    public function about(): Response
    {
        return Inertia::render('Public/About', [
            'settings' => $this->formatSettings(RestaurantSetting::current()),
        ]);
    }

    public function gallery(): Response
    {
        $galleryImages = GalleryImage::active()
            ->ordered()
            ->get()
            ->map(fn ($img) => $this->formatGallery($img));

        return Inertia::render('Public/Gallery', [
            'settings' => $this->formatSettings(RestaurantSetting::current()),
            'galleryImages' => $galleryImages,
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('Public/Contact', [
            'settings' => $this->formatSettings(RestaurantSetting::current()),
        ]);
    }

    public function reservation(): Response
    {
        return Inertia::render('Public/Reservation', [
            'settings' => $this->formatSettings(RestaurantSetting::current()),
        ]);
    }

    private function formatSettings(RestaurantSetting $s): array
    {
        return [
            'restaurant_name' => $s->restaurant_name,
            'tagline' => $s->tagline,
            'logo' => $s->logo_url,
            'phone' => $s->phone,
            'email' => $s->email,
            'address' => $s->address,
            'opening_hours' => $s->opening_hours,
            'map_url' => $s->map_url,
            'social_links' => $s->social_links ?? [],
            'hero_title' => $s->hero_title,
            'hero_description' => $s->hero_description,
            'hero_image' => $s->hero_image_url,
            'about_title' => $s->about_title,
            'about_description' => $s->about_description,
            'about_image' => $s->about_image_url,
        ];
    }

    private function formatMenuItem(MenuItem $item): array
    {
        return [
            'id' => $item->id,
            'category_id' => $item->category_id,
            'name' => $item->name,
            'description' => $item->description,
            'price' => $item->price,
            'image' => $item->image_url,
            'is_available' => $item->is_available,
            'is_featured' => $item->is_featured,
        ];
    }

    private function formatGallery(GalleryImage $img): array
    {
        return [
            'id' => $img->id,
            'title' => $img->title,
            'description' => $img->description,
            'image' => $img->image_url,
        ];
    }
}