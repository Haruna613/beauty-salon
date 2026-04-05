<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id', 'staff_id', 'coupon_id', 'status_id',
        'reservation_date', 'start_time', 'end_time', 'duration',
        'total_price', 'memo', 'admin_memo'
    ];

    public function menus()
    {
        return $this->belongsToMany(Menu::class);
    }
}
