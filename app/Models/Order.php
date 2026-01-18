<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pembeli',
        'email',
        'nama_produk',
        'jumlah',
        'total_harga',
        'status'
    ];
}
