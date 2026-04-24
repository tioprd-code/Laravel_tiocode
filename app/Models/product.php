<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
     protected $fillable = [
        'user_id',
        'products_name',
        'stock',
        'price',
     ];
     public function user ()
     {
        return $this->belongTo;(user::class);
     }
}
