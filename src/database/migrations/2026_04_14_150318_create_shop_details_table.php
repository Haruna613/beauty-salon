<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShopDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shop_details', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name');           // 店名
            $table->string('phone_number');        // 電話番号
            $table->string('postal_code');         // 郵便番号
            $table->string('address');             // 住所
            $table->text('access')->nullable();    // アクセス（長くなる可能性があるためtext型）
            $table->string('business_hours');      // 営業時間
            $table->string('closed_days');         // 休業日
            $table->integer('staff_count');        // スタッフ数
            $table->integer('seat_count');         // 座席数
            $table->decimal('latitude', 9, 6)->nullable();  // 緯度
            $table->decimal('longitude', 9, 6)->nullable(); // 経度
            $table->text('google_map_url')->nullable();     // 埋め込み用URLや地図リンク用
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shop_details');
    }
}
