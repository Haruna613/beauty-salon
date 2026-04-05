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
}
