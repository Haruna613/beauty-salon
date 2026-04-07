<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\Menu;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $res1 = Reservation::create([
            'customer_id' => 1,
            'staff_id' => 1,
            'coupon_id' => null,
            'status_id' => 2,
            'reservation_date' => '2026-03-01',
            'start_time' => '10:00',
            'end_time' => '11:30',
            'duration' => 90,
            'total_price' => 18000,
            'memo' => '静かに過ごしたいです。',
            'admin_memo' => '今回初めての担当',
        ]);

        $res1->menus()->attach([1, 3]);

        $res2 = Reservation::create([
            'customer_id' => 1,
            'staff_id' => 1,
            'coupon_id' => 2,
            'status_id' => 1,
            'reservation_date' => '2026-04-01',
            'start_time' => '14:00',
            'end_time' => '15:30',
            'duration' => 90,
            'total_price' => 19000,
        ]);

        $res2->menus()->attach([10]);

        $res3 = Reservation::create([
            'customer_id' => 2,
            'staff_id' => 1,
            'coupon_id' => 1,
            'status_id' => 1,
            'reservation_date' => '2026-04-01',
            'start_time' => '12:00',
            'end_time' => '13:30',
            'duration' => 90,
            'total_price' => 15000,
        ]);

        $res3->menus()->attach([8]);

        $res4 = Reservation::create([
            'customer_id' => 3,
            'staff_id' => 2,
            'coupon_id' => 1,
            'status_id' => 1,
            'reservation_date' => '2026-04-01',
            'start_time' => '12:00',
            'end_time' => '14:30',
            'duration' => 150,
            'total_price' => 23000,
        ]);

        $res4->menus()->attach([12]);

        $res5 = Reservation::create([
            'customer_id' => 4,
            'staff_id' => 2,
            'coupon_id' => 1,
            'status_id' => 2,
            'reservation_date' => '2025-11-01',
            'start_time' => '12:00',
            'end_time' => '14:30',
            'duration' => 150,
            'total_price' => 23000,
        ]);

        $res5->menus()->attach([12]);

        $res1 = Reservation::create([
            'customer_id' => 5,
            'staff_id' => 1,
            'coupon_id' => null,
            'status_id' => 3,
            'reservation_date' => '2026-03-30',
            'start_time' => '15:00',
            'end_time' => '16:15',
            'duration' => 75,
            'total_price' => 17000,
        ]);

        $res1->menus()->attach([2, 5]);
    }
}
