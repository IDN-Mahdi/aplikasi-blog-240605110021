@extends('layouts.visitor')

@section('content')
<div class="row">
    <div class="col-lg-8">
        @forelse($artikels as $a)
        <div class="card card-custom mb-4">
            <img src="{{ asset('uploads_artikel/' . $a->gambar) }}" class="img-custom" alt="{{ $a->judul }}" onerror="this.src='https://via.placeholder.com/800x400?text=Gambar+Artikel'">
            <div class="card-body p-4">
                <span class="badge rounded-pill badge-soft mb-2 px-3 py-2">{{ $a->kategori->nama_kategori }}</span>
                <h3 class="card-title fw-bold text-dark">{{ $a->judul }}</h3>
                <div class="d-flex align-items-center mb-3 text-muted small">
                    <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center me-2" style="width: 30px; height: 30px;">
                        {{ substr($a->penulis->nama_depan, 0, 1) }}
                    </div>
                    <span>{{ $a->penulis->nama_depan }} {{ $a->penulis->nama_belakang }} &bull; {{ explode(' |', $a->hari_tanggal)[0] }}</span>
                </div>
                <p class="card-text text-muted">{{ Str::limit($a->isi, 150) }}</p>
                <a href="{{ url('/artikel/'.$a->id) }}" class="btn btn-success rounded-pill px-4">Baca Selengkapnya &rarr;</a>
            </div>
        </div>
        @empty
        <div class="alert alert-info">Belum ada artikel.</div>
        @endforelse
    </div>

    <div class="col-lg-4">
        <div class="card card-custom sticky-top" style="top: 20px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Kategori Artikel</h5>
                <ul class="list-group list-group-flush">
                    <a href="{{ url('/') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 rounded-3 mb-1 {{ empty($kategori_aktif) ? 'bg-success text-white' : '' }}">
                        Semua Artikel
                    </a>
                    @foreach($kategoris as $k)
                    <a href="{{ url('/?kategori='.$k->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 rounded-3 mb-1 {{ $kategori_aktif == $k->id ? 'bg-success text-white' : '' }}">
                        {{ $k->nama_kategori }}
                        <span class="badge {{ $kategori_aktif == $k->id ? 'bg-white text-success' : 'bg-secondary bg-opacity-25 text-dark' }} rounded-pill">{{ $k->artikel_count }}</span>
                    </a>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection