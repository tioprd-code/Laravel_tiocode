<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika sudah jamak, tapi aman untuk didefinisikan)
    protected $table = 'products';

    // Kolom yang boleh diisi sesuai migrasi kamu
    protected $fillable = [
        'products_name', 
        'stock', 
        'price'
    ];
}