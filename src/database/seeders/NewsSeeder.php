<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $news = News::create([
        'staff_id' => 1,
        'title' => '4月限定 新作ヘアケア商品20%OFF',
        'subtitle' => '新生活の始まりに新しいシャンプーはいかがですか？',
        'content' => '4月限定価格 ¥3,000 -> ¥2,400 (20%OFF)',
        'description' => 'この春から新生活を迎えた皆さまへ
                            忙しい日々の疲れを癒す、シャンプーのご紹介です。
                            ベルガモットとカモミールの香りで
                            使うだけでリラックス効果が期待できます。
                            髪と頭皮に優しい天然由来成分100%のシャンプーです。',
        'image_path' => 'images/news/shampoo.jpg',
    ]);
    }
}
