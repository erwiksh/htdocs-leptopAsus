<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class petugas extends Model
{
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_petugas');
    }
}
