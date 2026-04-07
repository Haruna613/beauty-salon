<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $fillable = [
        'occupation_id', 'last_name', 'first_name', 'last_kana', 'first_kana',
        'phone', 'email', 'gender', 'birthday', 'postcode', 'address', 'visit_count', 'password'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function reservations()
    {
        // 1人の顧客は、複数の予約（Reservation）を持ちます
        return $this->hasMany(Reservation::class);
    }

    public function latestReservation() {
        return $this->hasOne(Reservation::class)->latestOfMany('reservation_date');
    }

    // 今日より前の最新1件（前回来店）
    public function pastReservations() {
        return $this->hasOne(Reservation::class)
            ->where('reservation_date', '<', now()->format('Y-m-d'))
            ->where('status_id', 2) // 来店済み
            ->latestOfMany('reservation_date');
    }
}
