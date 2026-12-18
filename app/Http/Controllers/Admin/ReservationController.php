<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ReservationController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Reservation::query()->latest();

        if ($request->filled('search')) {
            $query->search($request->string('search')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('date')) {
            $query->whereDate('reservation_date', $request->string('date')->toString());
        }

        $reservations = $query->paginate(15)->withQueryString()->through(fn (Reservation $r) => [
            'id' => $r->id,
            'customer_name' => $r->customer_name,
            'phone' => $r->phone,
            'guest_count' => $r->guest_count,
            'reservation_date' => $r->reservation_date?->format('Y-m-d'),
            'reservation_time' => substr((string) $r->reservation_time, 0, 5),
            'message' => $r->message,
            'status' => $r->status,
            'status_label' => $r->status_label,
            'created_at' => $r->created_at?->format('Y-m-d H:i'),
        ]);

        $counts = Reservation::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return Inertia::render('Admin/Reservations', [
            'reservations' => $reservations,
            'statuses' => Reservation::STATUSES,
            'counts' => [
                'all' => $counts->sum(),
                'pending' => $counts->get(Reservation::STATUS_PENDING, 0),
                'approved' => $counts->get(Reservation::STATUS_APPROVED, 0),
                'rejected' => $counts->get(Reservation::STATUS_REJECTED, 0),
                'completed' => $counts->get(Reservation::STATUS_COMPLETED, 0),
                'cancelled' => $counts->get(Reservation::STATUS_CANCELLED, 0),
            ],
            'filters' => $request->only(['search', 'status', 'date']),
        ]);
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Reservation::STATUSES))],
        ], [
            'status.required' => 'انتخاب وضعیت الزامی است.',
            'status.in' => 'وضعیت انتخاب‌شده معتبر نیست.',
        ]);

        $reservation->update(['status' => $validated['status']]);

        return back()->with('success', 'وضعیت رزرو با موفقیت تغییر کرد.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return back()->with('success', 'درخواست رزرو حذف شد.');
    }
}