<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $produk = [

        [
            'id' => 1,
            'nama' => 'Atomic Habits',
            'harga' => '120000',
            'kategori' => 'Self Improvement',
            'deskripsi' => 'Buku tentang membangun kebiasaan baik.',
            'gambar' => '/images/1.jpg'
        ],

        [
            'id' => 2,
            'nama' => 'Laskar Pelangi',
            'harga' => '85000',
            'kategori' => 'Novel',
            'deskripsi' => 'Novel inspiratif karya Andrea Hirata.',
            'gambar' => '/images/2.jpg'
        ],

        [
            'id' => 3,
            'nama' => 'Harry Potter',
            'harga' => '150000',
            'kategori' => 'Fantasi',
            'deskripsi' => 'Novel fantasi terkenal karya J.K Rowling.',
            'gambar' => '/images/3.jpg'
        ],

        [
            'id' => 4,
            'nama' => 'Rich Dad Poor Dad',
            'harga' => '110000',
            'kategori' => 'Keuangan',
            'deskripsi' => 'Buku pengelolaan keuangan terbaik.',
            'gambar' => '/images/4.jpg'
        ],

        [
            'id' => 5,
            'nama' => 'Belajar Laravel',
            'harga' => '95000',
            'kategori' => 'Teknologi',
            'deskripsi' => 'Panduan belajar framework Laravel.',
            'gambar' => '/images/5.jpg'
        ]
    ];

    public function home()
    {
        $pesan = "Selamat datang di website Katalog Penjualan Buku Online";

        return view('home', compact('pesan'));
    }

    public function index()
    {
        $produk = $this->produk;

        return view('produk.index', compact('produk'));
    }

    public function show($id)
    {
        $produkDitemukan = null;

        foreach ($this->produk as $item) {

            if ($item['id'] == $id) {
                $produkDitemukan = $item;
            }
        }

        return view('produk.show', compact('produkDitemukan'));
    }
}