<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Article extends Model
{
    protected $fillable = [
        'title',
        'body',
        'date',
        'user_id',
    ];

    // Un artículo pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
