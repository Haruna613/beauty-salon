<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
{
    $staffs = [
        [
            'name' => '斉藤 花子',
            'email' => 'hanako.saito@email.com',
            'password' => Hash::make('password'),
            'role' => 'スタイリスト',
            'image_path' => 'images/staff/staff_1.jpg',
            'message' => 'お客様のご希望に合わせたスタイリングが得意です！',
            'nomination_fee' => 1000,
        ],
        [
            'name' => '田中 太郎',
            'email' => 'taro.tanaka@email.com',
            'password' => Hash::make('password'),
            'role' => 'スタイリスト',
            'image_path' => 'images/staff/staff_2.jpg',
            'message' => '簡単なセットでまとまるようなカットが得意です！',
            'nomination_fee' => 1000,
        ],
        [
            'name' => '菅原 美咲',
            'email' => 'misaki.sugawara@email.com',
            'password' => Hash::make('password'),
            'role' => 'アシスタント',
            'image_path' => 'images/staff/staff_3.jpg',
            'message' => 'お客様にリラックスしていただけるような接客を心がけています！',
            'nomination_fee' => 0,
        ],
    ];

    foreach ($staffs as $staff) {
        \App\Models\Staff::create($staff);
    }
}
}
