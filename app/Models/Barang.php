<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
    'user_id',
    'nama_barang',
    'stok',
    'harga',
    'image'
];
}