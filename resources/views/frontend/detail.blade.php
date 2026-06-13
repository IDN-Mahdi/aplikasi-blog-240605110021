@extends('layouts.visitor')

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-success">Beranda</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/?kategori='.$artikel->id_kategori) }}" class="text-decoration-none text-success">{{ $artikel->kategori->nama_kategori }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($artikel->judul, 30) }}</li>
  </ol>
</nav>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom mb-4">
            <img src="{{ asset('uploads_artikel/' . $artikel->gambar) }}" class="img-custom" style="height: 400px;" alt="{{ $artikel->judul }}" onerror="this.src='https://via.placeholder.com/800x400?text=Gambar+Artikel'">
            <div class="card-body p-4 p-lg-5">
                <span class="badge rounded-pill badge-soft mb-3 px-3 py-2">{{ $artikel->kategori->nama_kategori }}</span>
                <h1 class="fw-bold mb-4">{{ $artikel->judul }}</h1>
                
                <div class="d-flex align-items-center border-bottom pb-4 mb-4">
                    <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center me-3" style="width: 45px; height: 45px; font-size: 1.2rem;">
                        {{ substr($artikel->penulis->nama_depan, 0, 1) }}
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $artikel->penulis->nama_depan }} {{ $artikel->penulis->nama_belakang }}</h6>
                        <small class="text-muted">{{ $artikel->hari_tanggal }}</small>
                    </div>
                </div>

                <div class="content text-muted" style="line-height: 1.8;">
                    {!! nl2br(e($artikel->isi)) !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-custom sticky-top" style="top: 20px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Artikel Terkait</h5>
                <div class="list-group list-group-flush">
                    @forelse($artikel_terkait as $terkait)
                    <a href="{{ url('/artikel/'.$terkait->id) }}" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex align-items-center">
                        <img src="{{ asset('uploads_artikel/' . $terkait->gambar) }}" class="rounded me-3" style="width: 70px; height: 70px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/70?text=Img'">
                        <div>
                            <h6 class="mb-1 text-dark" style="font-size: 0.95rem;">{{ Str::limit($terkait->judul, 40) }}</h6>
                            <small class="text-muted">{{ explode(' |', $terkait->hari_tanggal)[0] }}</small>
                        </div>
                    </a>
                    @empty
                    <p class="text-muted small">Tidak ada artikel terkait.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection