<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nisn',
        'nis',
        'nama',
        'photo',
        'tempat_tgllahir',
        'agama',
        'jurusan',
        'tahun_angkatan',
        'id_kelas',
        'alamat',
        'no_telp',
        'id_spp',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function spp()
    {
        return $this->belongsTo(Spp::class, 'id_spp');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'nisn');
    }

    // Menambahkan accessor untuk mendapatkan URL foto
    public function getPhotoUrlAttribute()
    {
        return asset('storage/' . $this->photo);
    }
}
