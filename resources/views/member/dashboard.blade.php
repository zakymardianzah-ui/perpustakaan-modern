@extends('layouts.app')

@section('content')
<div class="mb-5">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-dark mb-1">Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h2>
            <p class="text-muted">Cari buku favoritmu dan kembangkan pengetahuanmu hari ini.</p>
        </div>
        <div class="col-md-5">
            <form action="{{ route('member.dashboard') }}" method="GET">
                <div class="input-group shadow-sm border rounded-pill overflow-hidden bg-white">
                    <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-0 py-2" placeholder="Cari judul buku atau penulis..." value="{{ request('search') }}">
                    @if(request('search'))
                        <a href="{{ route('member.dashboard') }}" class="btn bg-white border-0 text-muted"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

@if($my_borrowings->count() > 0)
<div class="mb-5">
    <h4 class="fw-bold mb-4"><i class="bi bi-clock-history me-2 text-warning"></i>Buku yang Sedang Kamu Pinjam</h4>
    <div class="row g-3">
        @foreach($my_borrowings as $loan)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm bg-warning bg-opacity-10 border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-white rounded p-2 me-3">
                            <i class="bi bi-book text-warning fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">{{ $loan->book->title }}</h6>
                            <div class="mt-1">
                                <small class="text-muted d-block mb-2">Batas: {{ $loan->due_date->format('d M Y') }}</small>
                                
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <a href="{{ route('member.books.read', $loan->book_id) }}" class="btn btn-sm btn-primary rounded-pill px-3 me-2">
                                            <i class="bi bi-book-half me-1"></i> Baca Sekarang
                                        </a>
                                        @php $fine = $loan->calculateFine(); @endphp
                                        @if($fine > 0)
                                            <span class="badge bg-danger" title="Denda keterlambatan">Rp {{ number_format($fine, 0, ',', '.') }}</span>
                                        @endif
                                    </div>

                                    <form action="{{ route('borrowings.return', $loan->id) }}" method="POST" onsubmit="return confirm('Kembalikan buku ini sekarang?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link text-success p-0 fw-bold text-decoration-none">
                                            <i class="bi bi-arrow-return-left me-1"></i> Kembali
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="row g-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0">Katalog Buku Terbaru</h4>
        <a href="{{ route('member.books') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
    </div>
    
    @forelse($books as $book)
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm transition-up">
            <div class="position-relative">
                <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center rounded-top" style="height: 180px;">
                    @if($book->image_url)
                        <img src="{{ $book->image_url }}" alt="{{ $book->title }}" class="h-100 w-100 object-fit-cover rounded-top">
                    @else
                        <i class="bi bi-book text-primary opacity-25" style="font-size: 4rem;"></i>
                    @endif
                </div>
                <span class="position-absolute top-0 end-0 m-3 badge {{ $book->stock > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill shadow-sm">
                    {{ $book->stock > 0 ? 'Tersedia' : 'Habis' }}
                </span>
            </div>
            <div class="card-body p-3">
                <h6 class="fw-bold mb-1 text-truncate" title="{{ $book->title }}">{{ $book->title }}</h6>
                <p class="text-muted small mb-3">{{ $book->author }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small"><i class="bi bi-calendar-event me-1"></i>{{ $book->published_year }}</span>
                    <span class="badge bg-light text-dark fw-normal rounded-pill">Stok: {{ $book->stock }}</span>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pb-3 pt-0">
                <form action="{{ route('member.borrow') }}" method="POST">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                    <div class="input-group input-group-sm mb-2 shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 small text-muted">Durasi</span>
                        <select name="duration" class="form-select border-0 bg-white small" required>
                            <option value="3">3 Hari</option>
                            <option value="7" selected>7 Hari</option>
                            <option value="14">14 Hari</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill {{ $book->stock <= 0 ? 'disabled' : '' }} shadow-sm" {{ $book->stock <= 0 ? 'disabled' : '' }}>
                        <i class="bi bi-plus-lg me-1"></i> Pinjam
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
        <p class="text-muted">Maaf, belum ada koleksi buku saat ini.</p>
    </div>
    @endforelse
</div>

<style>
    .transition-up {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .transition-up:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>
@endsection
