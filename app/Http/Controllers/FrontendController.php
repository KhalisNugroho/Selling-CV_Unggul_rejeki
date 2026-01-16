<?php

namespace App\Http\Controllers;

use App\barang;
use App\kategori_barang;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function beranda()
    {
        // Mengambil kategori yang memiliki setidaknya 1 barang
        // dan memuat data barang di dalamnya
        $categories = kategori_barang::with('barang')->has('barang')->get();

        return view('frontend.beranda', compact('categories'));
    }
}