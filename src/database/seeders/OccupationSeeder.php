<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OccupationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $occupations = [
            ['name' => '学生'],
            ['name' => '会社員'],
            ['name' => '自営業'],
            ['name' => '主婦・主夫'],
            ['name' => '無職'],
            ['name' => 'その他'],
        ];

        foreach ($occupations as $occupation) {
            DB::table('occupations')->insert([
                'name' => $occupation['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
