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
        $reservation = Reservation::create([
            ...$request->validated(),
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