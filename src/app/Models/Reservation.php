<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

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

    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class, 'customer_id');
    }

    public function staff()
    {
        return $this->belongsTo(\App\Models\Staff::class, 'staff_id');
    }

    public function getStartTimeAttribute($value)
    {
        return Carbon::parse($value)->format('H:i');
    }

    public function getEndTimeAttribute($value)
    {
        return Carbon::parse($value)->format('H:i');
    }

    public function coupon() {
        return $this->belongsTo(Coupon::class);
    }

    public function status()
    {
        // 1つの予約は、1つのステータス（予約確定・来店済みなど）を持ちます
        return $this->belongsTo(Status::class);
    }
}
