<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Article;

class User extends Authenticatable
{
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    // Un usuario tiene muchos artículos
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
