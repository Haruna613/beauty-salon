<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Customer::create([
            'occupation_id' => 1,
            'last_name' => '山田',
            'first_name' => '夏子',
            'last_kana' => 'ヤマダ',
            'first_kana' => 'ナツコ',
            'phone' => '09012345678',
            'email' => 'customer@example.com',
            'gender_id' => 1,
            'birthday' => '2000-01-01',
            'postcode' => '060-0000',
            'address' => '北海道札幌市中央区...',
            'visit_count' => 0,
            'password' => Hash::make('password'),
        ]);
    }
}
