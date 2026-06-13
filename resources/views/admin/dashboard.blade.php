@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
@php
    $isAdmin = session('penulis_id') == 1;
    $role = $isAdmin ? 'Admin' : 'Penulis';
    $nama = session('penulis_nama');
@endphp

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8 mb-8 flex flex-col items-center text-center">
    <div class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600 mb-6">
        <i class="fas fa-home text-2xl"></i>
    </div>
    <h2 class="text-2xl font-bold text-slate-800 mb-2">Selamat datang, <span class="text-emerald-700">{{ $nama }} ({{ $role }})</span></h2>
    <p class="text-sm text-slate-500 mb-10">Silakan pilih menu di sebelah kiri untuk mulai mengelola konten blog.</p>
    
    <div class="w-full border-t border-slate-100 pt-8 grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
        <div class="bg-slate-50 rounded-lg p-5 border border-slate-100">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">LOGIN SEBAGAI</div>
            <div class="font-semibold text-slate-800 text-sm">{{ $nama }} ({{ $role }})</div>
        </div>
        <div class="bg-slate-50 rounded-lg p-5 border border-slate-100">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">WAKTU LOGIN</div>
            <div class="font-semibold text-slate-800 text-sm">
                {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y \p\u\k\u\l H.i') }}
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm font-medium text-slate-500 mb-1">Total Artikel</p>
                <h3 class="text-3xl font-bold tracking-tight text-slate-800">{{ $totalArtikel }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center text-xl">
                <i class="fas fa-file-alt"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm font-medium text-slate-500 mb-1">Total Kategori</p>
                <h3 class="text-3xl font-bold tracking-tight text-slate-800">{{ $totalKategori }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center text-xl">
                <i class="fas fa-folder"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm font-medium text-slate-500 mb-1">Total Penulis</p>
                <h3 class="text-3xl font-bold tracking-tight text-slate-800">{{ $totalPenulis }}</h3>
            </div>
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-lg flex items-center justify-center text-xl">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
</div>
@endsection