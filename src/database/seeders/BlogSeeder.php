<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Blog::create([
            'staff_id' => 1,
            'category_id' => 3,
            'coupon_id' => 1,
            'menu_id' => 10,
            'content' => '春らしく明るいカラーを取り入れた、ハイライトスタイルをお任せいただきました。
                        ハイライトを入れることで、動きのあるスタイルに仕上がります。
                        ぜひお試しください！',
            'image_path' => 'images/blog/blog.jpg',
        ]);
    }
}
