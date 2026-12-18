<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Reservation;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'menu_items' => MenuItem::count(),
                'categories' => MenuCategory::count(),
                'pending_reservations' => Reservation::where('status', Reservation::STATUS_PENDING)->count(),
                'approved_reservations' => Reservation::where('status', Reservation::STATUS_APPROVED)->count(),
                'gallery_images' => GalleryImage::count(),
            ],
            'recentReservations' => Reservation::latest()
                ->take(5)
                ->get()
                ->map(fn (Reservation $r) => [
                    'id' => $r->id,
                    'customer_name' => $r->customer_name,
                    'phone' => $r->phone,
                    'guest_count' => $r->guest_count,
                    'reservation_date' => $r->reservation_date?->format('Y-m-d'),
                    'reservation_time' => substr((string) $r->reservation_time, 0, 5),
                    'status' => $r->status,
                    'status_label' => $r->status_label,
                ]),
        ]);
    }
}