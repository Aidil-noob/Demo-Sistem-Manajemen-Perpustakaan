<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = ["judul", "pengarang", "tahun", "stok", "sampul"];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_buku');
    }
}
