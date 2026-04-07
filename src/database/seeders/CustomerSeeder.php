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
        $customers = [
        [
            'occupation_id' => 1,
            'last_name' => '山田',
            'first_name' => '夏子',
            'last_kana' => 'ヤマダ',
            'first_kana' => 'ナツコ',
            'phone' => '09012345678',
            'email' => 'natsuko.yamada@example.com',
            'gender_id' => 1,
            'birthday' => '2000-01-01',
            'postcode' => '060-0000',
            'address' => '北海道札幌市中央区南5条西11丁目サッポロマンション303',
            'visit_count' => 1,
            'password' => Hash::make('password'),
        ],
        [
            'occupation_id' => 2,
            'last_name' => '山本',
            'first_name' => '若菜',
            'last_kana' => 'ヤマモト',
            'first_kana' => 'ワカナ',
            'phone' => '09011112222',
            'email' => 'wakana.yamamoto@example.com',
            'gender_id' => 1,
            'birthday' => '2001-06-06',
            'postcode' => '060-0001',
            'address' => '北海道札幌市西区宮の森８条３丁目４−５',
            'visit_count' => 0,
            'password' => Hash::make('password'),
        ],
        [
            'occupation_id' => 3,
            'last_name' => '鈴木',
            'first_name' => '次郎',
            'last_kana' => 'スズキ',
            'first_kana' => 'ジロウ',
            'phone' => '09033334444',
            'email' => 'jiro.suzuki@example.com',
            'gender_id' => 2,
            'birthday' => '2002-07-07',
            'postcode' => '060-0002',
            'address' => '北海道札幌市北区...',
            'visit_count' => 0,
            'password' => Hash::make('password'),
        ],
        [
            'occupation_id' => 4,
            'last_name' => '近藤',
            'first_name' => 'かな',
            'last_kana' => 'コンドウ',
            'first_kana' => 'カナ',
            'phone' => '09055556666',
            'email' => 'kana.kondo@example.com',
            'gender_id' => 1,
            'birthday' => '2002-04-04',
            'postcode' => '060-0003',
            'address' => '北海道札幌市南区...',
            'visit_count' => 1,
            'password' => Hash::make('password'),
        ],
        [
            'occupation_id' => 5,
            'last_name' => '岡山',
            'first_name' => '莉子',
            'last_kana' => 'オカヤマ',
            'first_kana' => 'リコ',
            'phone' => '09077778888',
            'email' => 'lico.okayama@example.com',
            'gender_id' => 1,
            'birthday' => '2002-03-03',
            'postcode' => '060-0004',
            'address' => '北海道札幌市豊平区...',
            'visit_count' => 0,
            'password' => Hash::make('password'),
        ]];
        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
