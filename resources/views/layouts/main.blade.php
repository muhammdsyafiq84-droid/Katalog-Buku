<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Katalog Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{
            background: #f4f7fb;
        }

        .hero{
            background: linear-gradient(to right, #0d6efd, #4f9cff);
            color: white;
            padding: 80px;
            border-radius: 25px;
        }

        .card{
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
        }

        .card:hover{
            transform: translateY(-8px);
        }

        .book-img{
            height: 300px;
            object-fit: cover;
        }

        footer{
            margin-top: 100px;
        }

    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="/">
           BookStore
        </a>

        <div>

            <a href="/"
               class="btn btn-light me-2">
               Home
            </a>

            <a href="/produk"
               class="btn btn-warning">
               Katalog
            </a>

        </div>

    </div>

</nav>

<div class="container mt-5">

    @yield('content')

</div>

<footer class="bg-dark text-white text-center p-4">

    <h5>Katalog Penjualan Buku</h5>

    <p>Project UTS Laravel 2026</p>

</footer>

</body>
</html>