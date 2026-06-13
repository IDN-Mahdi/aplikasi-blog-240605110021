<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .bg-dark-custom { background-color: #1e293b !important; }
        .card-custom { border: none; border-radius: 1rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .img-custom { border-top-left-radius: 1rem; border-top-right-radius: 1rem; object-fit: cover; height: 250px; width: 100%; }
        .badge-soft { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark-custom py-3">
    <div class="container">
        <div>
            <a class="navbar-brand fw-bold mb-0" href="{{ url('/') }}">Blog Kami</a>
            <p class="text-white-50 mb-0" style="font-size: 0.85rem;">Artikel terbaru seputar teknologi dan pemrograman</p>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/') }}">Artikel</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/') }}">Kategori</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/') }}">Tentang</a></li>
                
                @if(session()->has('penulis_id'))
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-success rounded-pill px-3">Masuk CMS</a>
                    </li>
                @else
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">Login Penulis</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    @yield('content')
</div>

<footer class="bg-dark-custom text-white text-center py-4 mt-5">
    <div class="container">
        <small>&copy; 2026 Blog Kami. Seluruh hak cipta dilindungi.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>