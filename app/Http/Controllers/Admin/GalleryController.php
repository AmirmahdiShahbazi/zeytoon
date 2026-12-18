<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryImageRequest;
use App\Models\GalleryImage;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageUploadService $uploader)
    {
    }

    public function index(): Response
    {
        return Inertia::render('Admin/Gallery', [
            'images' => GalleryImage::ordered()->get(),
        ]);
    }

    public function store(GalleryImageRequest $request): RedirectResponse
    {
        $path = $this->uploader->upload($request->file('image'), 'gallery');

        GalleryImage::create([
            'title' => $request->string('title'),
            'description' => $request->input('description'),
            'image' => $path,
            'sort_order' => $request->integer('sort_order', 0),
            'is_active' => $request->boolean('is_active', true),
            'show_on_home' => $request->boolean('show_on_home', true),
        ]);

        return back()->with('success', 'تصویر جدید به گالری اضافه شد.');
    }

    public function update(GalleryImageRequest $request, GalleryImage $galleryImage): RedirectResponse
    {
        $data = [
            'title' => $request->string('title'),
            'description' => $request->input('description'),
            'sort_order' => $request->integer('sort_order', 0),
            'is_active' => $request->boolean('is_active', true),
            'show_on_home' => $request->boolean('show_on_home', true),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->upload(
                $request->file('image'),
                'gallery',
                $galleryImage->image
            );
        }

        $galleryImage->update($data);

        return back()->with('success', 'تصویر گالری با موفقیت ویرایش شد.');
    }

    public function destroy(GalleryImage $galleryImage): RedirectResponse
    {
        $this->uploader->delete($galleryImage->image);
        $galleryImage->delete();

        return back()->with('success', 'تصویر از گالری حذف شد.');
    }
}