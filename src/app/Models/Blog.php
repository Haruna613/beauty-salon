<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $fillable = ['staff_id', 'content', 'category_id', 'image_path', 'coupon_id', 'menu_id'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
