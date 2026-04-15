<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['name', 'discount_amount', 'scope_type', 'target_type', 'menu_id'];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

}
