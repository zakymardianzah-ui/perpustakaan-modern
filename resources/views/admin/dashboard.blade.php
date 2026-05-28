@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Dashboard Admin</h2>
    <p class="text-muted">Selamat datang kembali, {{ auth()->user()->name }}. Berikut adalah ringkasan hari ini.</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-journals fs-4 text-primary"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">+12%</span>
                </div>
                <h6 class="text-muted mb-1">Total Koleksi</h6>
                <h3 class="fw-bold mb-0">{{ $stats['total_books'] }} Buku</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <a href="{{ route('members.index') }}" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm transition-up">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-info bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-people fs-4 text-info"></i>
                        </div>
                    </div>
                    <h6 class="text-muted mb-1">Total Anggota</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $stats['total_members'] }} Orang</h3>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-arrow-left-right fs-4 text-warning"></i>
                    </div>
                </div>
                <h6 class="text-muted mb-1">Sedang Dipinjam</h6>
                <h3 class="fw-bold mb-0">{{ $stats['active_borrowings'] }} Transaksi</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-check2-circle fs-4 text-success"></i>
                    </div>
                </div>
                <h6 class="text-muted mb-1">Total Kembali</h6>
                <h3 class="fw-bold mb-0">{{ $stats['total_returned'] }} Transaksi</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Peminjaman Terbaru</h5>
                <a href="{{ route('borrowings.index') }}" class="btn btn-sm btn-link">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Anggota</th>
                                <th>Buku</th>
                                <th>Tanggal</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_borrowings as $borrowing)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-light rounded-circle p-2 me-2">
                                            <i class="bi bi-person text-secondary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium small">{{ $borrowing->member->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><div class="small fw-medium">{{ $borrowing->book->title }}</div></td>
                                <td class="small">{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M') }}</td>
                                <td class="text-end pe-4">
                                    <span class="badge {{ $borrowing->status === 'borrowed' ? 'bg-warning' : 'bg-success' }} bg-opacity-10 {{ $borrowing->status === 'borrowed' ? 'text-warning' : 'text-success' }} rounded-pill small">
                                        {{ $borrowing->status === 'borrowed' ? 'Dipinjam' : 'Kembali' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header">
                <h5 class="fw-bold mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('borrowings.create') }}" class="btn btn-primary py-3">
                        <i class="bi bi-plus-circle me-2"></i> Peminjaman Baru
                    </a>
                    <a href="{{ route('books.create') }}" class="btn btn-outline-primary py-3">
                        <i class="bi bi-book me-2"></i> Tambah Buku
                    </a>
                    <a href="{{ route('members.create') }}" class="btn btn-outline-info py-3 text-info">
                        <i class="bi bi-person-plus me-2"></i> Tambah Anggota
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
