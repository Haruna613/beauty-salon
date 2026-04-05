<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        \App\Models\Coupon::create([
            'name' => '【初回限定】全セットメニュー3000円OFF',
            'discount_amount' => 3000,
            'scope_type' => 'set_only',
            'target_type' => 'first',
            'menu_id' => null,
        ]);

        \App\Models\Coupon::create([
            'name' => '【再来の方へ】全セットメニュー2000円OFF',
            'discount_amount' => 2000,
            'scope_type' => 'set_only',
            'target_type' => 'repeat',
            'menu_id' => null,
        ]);
    }
}
