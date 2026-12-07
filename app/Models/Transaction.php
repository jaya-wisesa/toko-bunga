<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['nomor_nota', 'total_harga'];

    // satu transaksi punya banyak detail
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}