<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShopDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('shop_details')->insert([
            'shop_name'      => 'chouchou(シュシュ)',
            'phone_number'   => '03-1234-5678',
            'postal_code'    => '100-0001',
            'address'        => '北海道札幌市中央区1-1',
            'access'         => '大通駅より徒歩5分',
            'business_hours' => '10:00〜19:00',
            'closed_days'    => '毎週火曜日.水曜日',
            'staff_count'    => 3,
            'seat_count'     => 2,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }
}
