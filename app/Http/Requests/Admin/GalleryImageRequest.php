<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GalleryImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'show_on_home' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان تصویر الزامی است.',
            'image.required' => 'انتخاب فایل تصویر الزامی است.',
            'image.image' => 'فایل آپلودشده معتبر نیست.',
            'image.mimes' => 'فرمت مجاز تصاویر: JPG، PNG یا WebP.',
            'image.max' => 'حجم تصویر نباید بیش از ۳ مگابایت باشد.',
        ];
    }
}