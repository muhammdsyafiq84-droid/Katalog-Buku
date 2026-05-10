@extends('layouts.main')

@section('content')

<div class="hero shadow">

    <h1 class="display-4 fw-bold">
        Katalog Penjualan Buku
    </h1>

    <p class="fs-4 mt-3">
        {{ $pesan }}
    </p>

    <a href="/produk"
       class="btn btn-warning btn-lg mt-3">
       Lihat Katalog
    </a>

</div>

<div class="row mt-5">

    <div class="col-md-6">

        <div class="card shadow p-4">

            <h3>Visi</h3>

            <p>
                Menjadi toko buku online terbaik
                dengan koleksi buku berkualitas.
            </p>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow p-4">

            <h3>Misi</h3>

            <ul>
                <li>Menyediakan buku berkualitas.</li>
                <li>Meningkatkan minat baca.</li>
                <li>Memberikan pelayanan terbaik.</li>
            </ul>

        </div>

    </div>

</div>

@endsection