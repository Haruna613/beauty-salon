<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    protected $fillable = ['staff_id', 'title', 'subtitle', 'content', 'description', 'image_path'];
    public function staff()
    {
        // ニュースは、一人のスタッフ(Staff)に属しています
        return $this->belongsTo(Staff::class);
    }
}
