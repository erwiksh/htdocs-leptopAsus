<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerbitModel extends Model
{
    use HasFactory;
    protected $table        = "penerbit";
    protected $fillable     = ['nama_penerbit','alamat','kota','hp'];
    protected $primaryKey  = 'id_penerbit';

}
