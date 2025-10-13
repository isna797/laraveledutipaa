<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $buku = [
            ['judul' => 'Senja di Ujung Jalan', 'penulis' => 'Rara Sari', 'tahun' => 2020],
            ['judul' => 'Langit Tanpa Bintang', 'penulis' => 'Budi Santoso', 'tahun' => 2021],
            ['judul' => 'Hujan di Bulan Juni', 'penulis' => 'Sapardi Djoko Damono', 'tahun' => 2015],
            ['judul' => 'Sepotong Senja untuk Pacarku', 'penulis' => 'Seno Gumira Ajidarma', 'tahun' => 2002],
            ['judul' => 'Robohnya Surau Kami', 'penulis' => 'A.A. Navis', 'tahun' => 1955],
            ['judul' => 'Anak Revolusi', 'penulis' => 'Pramoedya Ananta Toer', 'tahun' => 1978],
            ['judul' => 'Malam Jahanam', 'penulis' => 'Motinggo Busye', 'tahun' => 1963],
            ['judul' => 'Matahari di Balik Bukit', 'penulis' => 'Sinta Lestari', 'tahun' => 2022],
            ['judul' => 'Kisah di Balik Senyum', 'penulis' => 'Andi Pratama', 'tahun' => 2019],
        ];

        return view('home', compact('buku'));
    }

    public function submit(Request $request)
    {
        return redirect('/home')->with([
            'nama' => $request->nama,
            'pesan' => $request->message
        ]);
    }
}
