<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = [];

        return view('daftarbuku', compact('buku'));
    }
}
