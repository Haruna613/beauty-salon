<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $menus = [
            [
            'name' => 'カット（シャンプー・ブロー込）',
            'price' => 5000,
            'duration' => 30,
            'description' => 'お客様の骨格や髪質に合わせた似合わせカットです。',
            'categories' => [1],
            ],
            [
            'name' => '前髪カット',
            'price' => 1000,
            'duration' => 15,
            'description' => '顔まわりともみあげを含めたメンテナンスカットです。',
            'categories' => [1],
            ],
            [
            'name' => 'スペシャルトリートメント',
            'price' => 12000,
            'duration' => 60,
            'description' => '髪のダメージを集中補修する最高級トリートメントです。',
            'categories' => [2],
            ],
            [
            'name' => 'ベーシックトリートメント',
            'price' => 8000,
            'duration' => 30,
            'description' => '髪の内部と表面を補修し、ツヤのある髪へと導くトリートメントです。',
            'categories' => [2],
            ],
            [
            'name' => 'カラー',
            'price' => 15000,
            'duration' => 60,
            'description' => '全体を染めるカラーリングです。',
            'categories' => [3],
            ],
            [
            'name' => 'ダブルカラー',
            'price' => 20000,
            'duration' => 150,
            'description' => '髪のダメージを抑えながら明るい色に染めるカラーリングです。',
            'categories' => [3],
            ],
            [
            'name' => 'パーマ',
            'price' => 20000,
            'duration' => 120,
            'description' => '髪のダメージを抑えながら、自然なカールをつけるパーマです。',
            'categories' => [4],
            ],
            [
            'name' => 'カット＋スペシャルトリートメント',
            'price' => 17000,
            'duration' => 90,
            'description' => 'カットとスペシャルトリートメントを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 2],
            ],
            [
            'name' => 'カラー＋ベーシックトリートメント',
            'price' => 13000,
            'duration' => 60,
            'description' => 'カラーとベーシックトリートメントを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1,2],
            ],
            [
            'name' => 'カット＋カラー',
            'price' => 20000,
            'duration' => 90,
            'description' => 'カットとカラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 3],
            ],
            [
            'name' => 'カット＋ダブルカラー',
            'price' => 25000,
            'duration' => 180,
            'description' => 'カットとダブルカラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 3],
            ],
            [
            'name' => 'カット＋パーマ',
            'price' => 25000,
            'duration' => 150,
            'description' => 'カットとパーマを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 4],
            ],
            [
            'name' => 'スペシャルトリートメント＋カラー',
            'price' => 27000,
            'duration' => 120,
            'description' => 'スペシャルトリートメントとカラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [2, 3],
            ],
            [
            'name' => 'スペシャルトリートメント＋ダブルカラー',
            'price' => 32000,
            'duration' => 210,
            'description' => 'スペシャルトリートメントとダブルカラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [2, 3],
            ],
            [
            'name' => 'ベーシックトリートメント＋カラー',
            'price' => 23000,
            'duration' => 90,
            'description' => 'ベーシックトリートメントとカラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [2, 3],
            ],
            [
            'name' => 'ベーシックトリートメント＋ダブルカラー',
            'price' => 28000,
            'duration' => 180,
            'description' => 'ベーシックトリートメントとダブルカラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [2, 3],
            ],
            [
            'name' => 'スペシャルトリートメント＋パーマ',
            'price' => 32000,
            'duration' => 180,
            'description' => 'スペシャルトリートメントとパーマを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [2, 4],
            ],
            [
            'name' => 'カット+スペシャルトリートメント＋カラー',
            'price' => 32000,
            'duration' => 150,
            'description' => 'カット、スペシャルトリートメント、カラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 2, 3],
            ],
            [
            'name' => 'カット+スペシャルトリートメント＋ダブルカラー',
            'price' => 37000,
            'duration' => 240,
            'description' => 'カット、スペシャルトリートメント、ダブルカラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 2, 3],
            ],
            [
            'name' => 'カット+ベーシックトリートメント＋カラー',
            'price' => 28000,
            'duration' => 120,
            'description' => 'カット、ベーシックトリートメント、カラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 2, 3],
            ],
            [
            'name' => 'カット+ベーシックトリートメント＋ダブルカラー',
            'price' => 33000,
            'duration' => 210,
            'description' => 'カット、ベーシックトリートメント、ダブルカラーを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 2, 3],
            ],
            [
            'name' => 'カット+スペシャルトリートメント＋パーマ',
            'price' => 37000,
            'duration' => 210,
            'description' => 'カット、スペシャルトリートメント、パーマを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 2, 4],
            ],
            [
            'name' => 'カット+ベーシックトリートメント＋パーマ',
            'price' => 33000,
            'duration' => 180,
            'description' => 'カット、ベーシックトリートメント、パーマを組み合わせたサービスです。',
            'is_set' => true,
            'categories' => [1, 2, 4],
            ],
        ];

        foreach ($menus as $item) {
        $categoryIds = $item['categories'];
        unset($item['categories']);

        $menu = Menu::create($item);

        $menu->categories()->attach($categoryIds);
    }
    }
}
