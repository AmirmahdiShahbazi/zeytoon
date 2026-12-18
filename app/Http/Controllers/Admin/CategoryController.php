<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuCategoryRequest;
use App\Models\MenuCategory;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        $categories = MenuCategory::withCount('items')
            ->ordered()
            ->get();

        return Inertia::render('Admin/Categories', [
            'categories' => $categories,
        ]);
    }

    public function store(MenuCategoryRequest $request): RedirectResponse
    {
        MenuCategory::create([
            ...$request->validated(),
            'sort_order' => $request->integer('sort_order', 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'دسته‌بندی جدید با موفقیت ایجاد شد.');
    }

    public function update(MenuCategoryRequest $request, MenuCategory $category): RedirectResponse
    {
        $category->update([
            ...$request->validated(),
            'sort_order' => $request->integer('sort_order', 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'دسته‌بندی با موفقیت ویرایش شد.');
    }

    public function toggleActive(MenuCategory $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', 'وضعیت دسته‌بندی به‌روزرسانی شد.');
    }

    public function destroy(MenuCategory $category): RedirectResponse
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'ابتدا غذاهای این دسته‌بندی را حذف یا منتقل کنید.');
        }

        $category->delete();

        return back()->with('success', 'دسته‌بندی با موفقیت حذف شد.');
    }
}