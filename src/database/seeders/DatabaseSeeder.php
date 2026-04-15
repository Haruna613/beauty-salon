<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            GenderSeeder::class,
            OccupationSeeder::class,
            CategorySeeder::class,
            StatusSeeder::class,
            StaffSeeder::class,
            ItemSeeder::class,
            MenuSeeder::class,
            CouponSeeder::class,
            CustomerSeeder::class,
            ReservationSeeder::class,
            NewsSeeder::class,
            TagSeeder::class,
            HairStyleSeeder::class,
            BlogSeeder::class,
            ShopDetailSeeder::class,
        ]);
    }
}
