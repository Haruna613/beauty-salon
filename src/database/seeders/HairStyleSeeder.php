<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HairStyle;

class HairStyleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $style = HairStyle::create([
            'staff_id' => 1,
            'image_path' => 'images/hair-style/hair-style.jpg',
            'description' => 'コテで巻いたような仕上がりの
                                パーマスタイルです。',
        ]);

        $style->tags()->attach(6);
    }
}
