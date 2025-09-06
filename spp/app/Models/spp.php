<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class spp extends Model
{
    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'id_spp');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_spp');
    }
}
