<?php

namespace App\Http\Controllers;

use App\barang;
use App\kategori_barang;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function login()
    {
        return view('guest.login');
    }

    public function daftar()
    {
        return view('guest.daftar');
    }

    public function beranda()
    {
        $categories = kategori_barang::with('barang')->has('barang')->get();

        return view('guest.beranda', compact('categories'));
    }
}
