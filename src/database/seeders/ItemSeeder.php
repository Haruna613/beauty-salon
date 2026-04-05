<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'オーガニックシャンプー',
                'price' => 3000,
                'description' => '髪と頭皮に優しい天然由来成分100%のシャンプーです。',
                'image_path' => 'images/items/shampoo.jpg',
            ],
            [
                'name' => 'モイストコンディショナー',
                'price' => 3000,
                'description' => 'パサつきを抑え、しっとりとした質感に仕上げます。',
                'image_path' => 'images/items/conditioner.jpg',
            ],
            [
                'name' => 'リペアトリートメント',
                'price' => 3500,
                'description' => 'ダメージヘアを集中的に補修する高機能トリートメントです。',
                'image_path' => 'images/items/treatment.jpg',
            ],
            [
                'name' => 'シルキーヘアミルク',
                'price' => 2000,
                'description' => 'お風呂上がりの濡れた髪に。指通りの良いサラサラな髪へ。',
                'image_path' => 'images/items/hairmilk.jpg',
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
