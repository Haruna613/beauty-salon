<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReservationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('staff_id')->constrained('staffs');
            $table->foreignId('coupon_id')->nullable()->constrained();
            $table->foreignId('status_id')->constrained();

            $table->date('reservation_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('duration');

            $table->integer('total_price');
            $table->text('memo')->nullable();
            $table->text('admin_memo')->nullable();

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
        Schema::dropIfExists('reservation');
    }
}
