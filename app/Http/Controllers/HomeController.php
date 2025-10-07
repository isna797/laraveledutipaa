<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $buku = [
            ['judul' => 'Hujan di Bulan Juni', 'penulis' => 'Sapardi Djoko Damono', 'tahun' => 2015],
            ['judul' => 'Sepotong Senja untuk Pacarku', 'penulis' => 'Seno Gumira Ajidarma', 'tahun' => 2002],
            ['judul' => 'Robohnya Surau Kami', 'penulis' => 'A.A. Navis', 'tahun' => 1955],
            ['judul' => 'Anak Revolusi', 'penulis' => 'Pramoedya Ananta Toer', 'tahun' => 1978],
            ['judul' => 'Malam Jahanam', 'penulis' => 'Motinggo Busye', 'tahun' => 1963],
        ];

        return view('home', ['buku' => $buku]);
    }
}
