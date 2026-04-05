<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $statuses = [
            ['name' => '予約確定'],
            ['name' => '来店済み'],
            ['name' => 'キャンセル'],
        ];

        foreach ($statuses as $status) {
            DB::table('statuses')->insert([
                'name' => $status['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
