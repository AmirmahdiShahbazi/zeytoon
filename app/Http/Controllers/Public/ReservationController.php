<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ReservationRequest;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;

class ReservationController extends Controller
{
    public function store(ReservationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if (config('zeytoon.demo_mode')) {
            return back()->with([
                'success' => 'درخواست آزمایشی شما با موفقیت بررسی شد. (در نسخه دمو، اطلاعات در پایگاه داده ذخیره نمی‌شوند.)',
                'reservation_summary' => [
                    'id' => 'دمو',
                    'customer_name' => $validated['customer_name'],
                    'guest_count' => $validated['guest_count'],
                    'reservation_date' => $validated['reservation_date'],
                    'reservation_time' => $validated['reservation_time'],
                ],
            ]);
        }

        $reservation = Reservation::create([
            ...$validated,
            'status' => Reservation::STATUS_PENDING,
        ]);

        return back()->with([
            'success' => 'درخواست رزرو شما با موفقیت ثبت شد. برای هماهنگی نهایی، رستوران با شما تماس خواهد گرفت.',
            'reservation_summary' => [
                'id' => $reservation->id,
                'customer_name' => $reservation->customer_name,
                'guest_count' => $reservation->guest_count,
                'reservation_date' => $reservation->reservation_date?->format('Y-m-d'),
                'reservation_time' => substr((string) $reservation->reservation_time, 0, 5),
            ],
        ]);
    }
}