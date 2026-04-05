<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;
use App\Models\News;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $latestNews = News::latest()->first();

        Banner::create([
            'title' => '4月限定 新作ヘアケア商品20%OFF',
            'image_path' => 'images/banners/shampoo.jpg',
            'link_url' => $latestNews ? '/news/' . $latestNews->id : '#',
            'order' => 1,
        ]);
    }
}
