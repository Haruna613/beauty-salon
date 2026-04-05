<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $genders = [
            ['name' => '女性'],
            ['name' => '男性'],
            ['name' => 'その他'],
        ];

        foreach ($genders as $gender) {
            DB::table('genders')->insert([
                'name' => $gender['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
