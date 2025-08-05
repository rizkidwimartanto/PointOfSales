<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    protected $fillable = ['ID_Transaksi', 'ID_Barang', 'jumlah', 'Harga'];
}
