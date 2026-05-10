@extends('layouts.main')

@section('content')

@if($produkDitemukan)

<div class="card shadow p-5">

    <div class="row">

        <div class="col-md-4">

            <img src="{{ $produkDitemukan['gambar'] }}"
                 class="img-fluid rounded">

        </div>

        <div class="col-md-8">

            <h1 class="fw-bold">
                {{ $produkDitemukan['nama'] }}
            </h1>

            <span class="badge bg-primary mt-2">
                {{ $produkDitemukan['kategori'] }}
            </span>

            <h3 class="text-success mt-3">
                Rp {{ $produkDitemukan['harga'] }}
            </h3>

            <p class="mt-4 fs-5">
                {{ $produkDitemukan['deskripsi'] }}
            </p>

            <a href="/produk"
               class="btn btn-dark mt-3">

               Kembali

            </a>

        </div>

    </div>

</div>

@else

<div class="alert alert-danger">

    Produk tidak tersedia

</div>

@endif

@endsection