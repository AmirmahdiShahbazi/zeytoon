<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuItemRequest;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MenuItemController extends Controller
{
    public function __construct(private readonly ImageUploadService $uploader)
    {
    }

    public function index(): Response
    {
        $items = MenuItem::with('category:id,name')
            ->ordered()
            ->get();

        $categories = MenuCategory::ordered()->get(['id', 'name', 'is_active']);

        return Inertia::render('Admin/Menu', [
            'items' => $items,
            'categories' => $categories,
        ]);
    }

    public function store(MenuItemRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->upload($request->file('image'), 'menu');
        }

        $data['is_available'] = $request->boolean('is_available', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['sort_order'] = $request->integer('sort_order', 0);

        MenuItem::create($data);

        return back()->with('success', 'غذای جدید به منو اضافه شد.');
    }

    public function update(MenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->upload(
                $request->file('image'),
                'menu',
                $menuItem->image
            );
        }

        $data['is_available'] = $request->boolean('is_available', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['sort_order'] = $request->integer('sort_order', 0);

        $menuItem->update($data);

        return back()->with('success', 'اطلاعات غذا با موفقیت ویرایش شد.');
    }

    public function toggleAvailability(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update(['is_available' => ! $menuItem->is_available]);

        return back()->with('success', 'وضعیت موجودی غذا تغییر کرد.');
    }

    public function toggleFeatured(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update(['is_featured' => ! $menuItem->is_featured]);

        return back()->with('success', 'وضعیت نمایش در بخش محبوب‌ها تغییر کرد.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $this->uploader->delete($menuItem->image);
        $menuItem->delete();

        return back()->with('success', 'غذا از منو حذف شد.');
    }
}