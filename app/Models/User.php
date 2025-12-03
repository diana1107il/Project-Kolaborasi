<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'nama',
        'username',
        'password',
        'kelamin',
        'alamat',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
