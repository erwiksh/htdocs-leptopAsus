<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;
use App\Models\penerbit;


class IndexController extends Controller
{
    public function index(){
    $penerbit = penerbit::all();

    }

}
