<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HairStyle extends Model
{
    use HasFactory;
    protected $fillable = ['staff_id', 'image_path', 'description'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function staff()
    {
        return $this->belongsTo(\App\Models\Staff::class, 'staff_id');
    }
}
