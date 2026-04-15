<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Authenticatable
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'staffs';
    protected $fillable = ['name','email', 'password', 'role', 'image_path', 'message', 'nomination_fee'];

}
