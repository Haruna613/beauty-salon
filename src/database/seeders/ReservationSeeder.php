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
            'status_id' => 1,
            'reservation_date' => '2026-05-01',
            'start_time' => '10:00:00',
            'end_time' => '11:30:00',
            'duration' => 90,
            'total_price' => 18000,
            'memo' => '静かに過ごしたいです。',
            'admin_memo' => '今回初めての担当',
        ]);

        $res1->menus()->attach([1, 3]);

        $res2 = Reservation::create([
            'customer_id' => 1,
            'staff_id' => 2,
            'coupon_id' => 2,
            'status_id' => 1,
            'reservation_date' => '2026-05-02',
            'start_time' => '14:00:00',
            'end_time' => '15:30:00',
            'duration' => 90,
            'total_price' => 19000,
        ]);

        $res2->menus()->attach([10]);
    }
}
