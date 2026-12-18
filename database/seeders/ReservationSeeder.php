<?php

namespace Database\Seeders;

use App\Models\Reservation;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        if (Reservation::query()->exists()) {
            return;
        }

        Reservation::insert([
            [
                'customer_name' => 'سارا محمدی',
                'phone' => '09123456789',
                'guest_count' => 4,
                'reservation_date' => now()->addDay()->toDateString(),
                'reservation_time' => '20:30:00',
                'message' => 'میز نزدیک پنجره لطفاً',
                'status' => Reservation::STATUS_PENDING,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'امیرحسین کریمی',
                'phone' => '09129876543',
                'guest_count' => 2,
                'reservation_date' => now()->addDays(2)->toDateString(),
                'reservation_time' => '13:30:00',
                'message' => null,
                'status' => Reservation::STATUS_APPROVED,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}