@extends('layouts.app')

@section('content')
<div class="row align-items-center mt-5">
    <div class="col-lg-6">
        <h1 class="display-4 fw-bold text-dark mb-3">Selamat Datang di <span class="text-primary">ModernLib</span></h1>
        <p class="lead text-muted mb-4">Sistem manajemen perpustakaan pintar yang memudahkan Anda dalam mencari, meminjam, dan mengelola koleksi buku favorit dengan cepat dan aman.</p>
        
        @guest
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 shadow-sm fw-bold">
                    Mulai Sekarang <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        @else
            <div class="d-flex gap-2">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg px-4 shadow-sm fw-bold">
                        Panel Admin <i class="bi bi-speedometer2 ms-2"></i>
                    </a>
                @else
                    <a href="{{ route('member.books') }}" class="btn btn-primary btn-lg px-4 shadow-sm fw-bold">
                        Lihat Katalog <i class="bi bi-journals ms-2"></i>
                    </a>
                @endif
            </div>
        @endguest
    </div>
    <div class="col-lg-6 d-none d-lg-block">
        <div class="bg-primary bg-opacity-10 rounded-circle p-5 text-center">
            <i class="bi bi-book-half text-primary" style="font-size: 10rem;"></i>
        </div>
    </div>
</div>

<div class="row mt-5 pt-5 text-center">
    <div class="col-md-4">
        <div class="p-4 rounded-4 bg-white shadow-sm mb-4">
            <i class="bi bi-lightning-charge text-warning fs-1 mb-3"></i>
            <h5 class="fw-bold">Cepat & Efisien</h5>
            <p class="text-muted small">Pencatatan peminjaman dan pengembalian hanya dalam hitungan detik.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 rounded-4 bg-white shadow-sm mb-4">
            <i class="bi bi-shield-check text-success fs-1 mb-3"></i>
            <h5 class="fw-bold">Data Terproteksi</h5>
            <p class="text-muted small">Keamanan data anggota dan koleksi buku menjadi prioritas utama kami.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 rounded-4 bg-white shadow-sm mb-4">
            <i class="bi bi-phone text-info fs-1 mb-3"></i>
            <h5 class="fw-bold">Ramah Mobile</h5>
            <p class="text-muted small">Akses perpustakaan dari perangkat mana pun dengan antarmuka responsif.</p>
        </div>
    </div>
</div>
@endsection
