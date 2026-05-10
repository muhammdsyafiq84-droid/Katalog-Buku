@extends('layouts.main')

@section('content')

<h1 class="fw-bold mb-4">
    Katalog Buku
</h1>

<div class="row">

@foreach($produk as $item)

<div class="col-md-4 mb-4">

    <div class="card shadow h-100">

        <img src="{{ $item['gambar'] }}"
             class="book-img">

        <div class="card-body">

            <span class="badge bg-primary">
                {{ $item['kategori'] }}
            </span>

            <h4 class="mt-3 fw-bold">
                {{ $item['nama'] }}
            </h4>

            <h5 class="text-success">
                Rp {{ $item['harga'] }}
            </h5>

            <p>
                {{ $item['deskripsi'] }}
            </p>

            <a href="/produk/{{ $item['id'] }}"
               class="btn btn-primary w-100">

               Detail Buku

            </a>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection