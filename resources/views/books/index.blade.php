@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <h2 class="fw-bold mb-0 text-dark"><i class="bi bi-journals me-2"></i>Daftar Buku</h2>
    
    <div class="d-flex gap-2">
        <form action="{{ url()->current() }}" method="GET" class="d-flex">
            <div class="input-group shadow-sm border rounded-pill overflow-hidden bg-white">
                <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-0 py-2" placeholder="Cari buku..." value="{{ request('search') }}" style="min-width: 200px;">
                @if(request('search'))
                    <a href="{{ url()->current() }}" class="btn bg-white border-0 text-muted"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('books.create') }}" class="btn btn-primary shadow-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah
        </a>
        @endif
    </div>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
    @forelse($books as $book)
    <div class="col">
        <div class="card h-100 shadow-sm border-0 hover-lift transition-all">
            <div class="position-relative overflow-hidden">
                @if($book->image_url)
                    <img src="{{ $book->image_url }}" class="card-img-top" alt="{{ $book->title }}" style="height: 300px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                        <i class="bi bi-book text-muted fs-1"></i>
                    </div>
                @endif
                <div class="position-absolute top-0 end-0 m-2">
                    @if($book->stock > 0)
                        <span class="badge bg-success shadow-sm">{{ $book->stock }} Stok</span>
                    @else
                        <span class="badge bg-danger shadow-sm">Habis</span>
                    @endif
                </div>
            </div>
            <div class="card-body d-flex flex-column p-3">
                <h6 class="card-title fw-bold text-dark mb-1 text-truncate" title="{{ $book->title }}">{{ $book->title }}</h6>
                <p class="card-text text-muted small mb-3">
                    <i class="bi bi-person me-1"></i>{{ $book->author }}<br>
                    <i class="bi bi-calendar-event me-1"></i>{{ $book->published_year }}
                </p>
                
                <div class="mt-auto pt-2 border-top">
                    @if(auth()->user()->role === 'admin')
                        <div class="d-flex gap-2">
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary flex-grow-1 rounded-pill">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('member.borrow') }}" method="POST">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <div class="d-flex flex-column gap-2">
                                <select name="duration" class="form-select form-select-sm rounded-pill" required>
                                    <option value="3">3 Hari</option>
                                    <option value="7" selected>7 Hari</option>
                                    <option value="14">14 Hari</option>
                                    <option value="30">30 Hari</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary rounded-pill w-100 {{ $book->stock <= 0 ? 'disabled' : '' }}" {{ $book->stock <= 0 ? 'disabled' : '' }}>
                                    <i class="bi bi-bookmark-plus me-1"></i>Pinjam
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
        <h5 class="fw-bold">Belum ada data buku</h5>
        <p>Silakan tambah buku baru atau coba kata kunci pencarian lain.</p>
    </div>
    @endforelse
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>

@endsection