<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $fillable = [
        'user_id',
        'total'
    ];

    public function user ()
    {
        return $this->belongTo;(User::class);
    }
}
