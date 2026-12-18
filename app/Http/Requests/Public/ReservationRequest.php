<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic  = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $latin   = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $normalize = fn (?string $val) => $val !== null
            ? str_replace([...$persian, ...$arabic], [...$latin, ...$latin], trim($val))
            : null;

        $this->merge([
            'phone' => $normalize($this->input('phone')),
            'guest_count' => $normalize($this->input('guest_count')),
        ]);
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^(0|\+98)?9\d{9}$|^0\d{2,3}\d{7,8}$/'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:30'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'لطفاً نام و نام خانوادگی خود را وارد کنید.',
            'customer_name.min' => 'نام باید حداقل ۲ کاراکتر باشد.',
            'phone.required' => 'وارد کردن شماره تماس الزامی است.',
            'phone.regex' => 'لطفاً یک شماره تماس معتبر (مثلاً ۰۹۱۲۳۴۵۶۷۸۹) وارد کنید.',
            'guest_count.required' => 'تعداد نفرات را مشخص کنید.',
            'guest_count.integer' => 'تعداد نفرات باید به‌صورت عدد باشد.',
            'guest_count.min' => 'حداقل تعداد نفرات ۱ نفر است.',
            'guest_count.max' => 'برای رزرو بیش از ۳۰ نفر لطفاً تلفنی تماس بگیرید.',
            'reservation_date.required' => 'لطفاً تاریخ رزرو را انتخاب کنید.',
            'reservation_date.after_or_equal' => 'تاریخ رزرو نمی‌تواند مربوط به گذشته باشد.',
            'reservation_time.required' => 'لطفاً ساعت موردنظر را انتخاب کنید.',
            'reservation_time.date_format' => 'فرمت ساعت واردشده معتبر نیست.',
            'message.max' => 'توضیحات نباید بیشتر از ۵۰۰ کاراکتر باشد.',
        ];
    }
}