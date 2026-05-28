@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0 text-dark"><i class="bi bi-arrow-left-right me-2"></i>Data Peminjaman</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Catat Peminjaman Baru
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Buku</th>
                        <th>Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Tgl Kembali</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $borrowing)
                    <tr>
                        <td class="ps-4">{{ $borrowing->id }}</td>
                        <td class="fw-medium">{{ $borrowing->book->title ?? 'Buku Dihapus' }}</td>
                        <td>{{ $borrowing->member->name ?? 'Anggota Dihapus' }}</td>
                        <td>{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}</td>
                        <td>
                            <span class="{{ $borrowing->status === 'borrowed' && $borrowing->due_date && now()->gt($borrowing->due_date) ? 'text-danger fw-bold' : '' }}">
                                {{ $borrowing->due_date ? $borrowing->due_date->format('d M Y') : '-' }}
                            </span>
                        </td>
                        <td>{{ $borrowing->return_date ? $borrowing->return_date->format('d M Y') : '-' }}</td>
                        <td>
                            @if($borrowing->status === 'returned')
                                @if($borrowing->fine_amount > 0)
                                    <span class="badge bg-danger">Rp {{ number_format($borrowing->fine_amount, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            @else
                                @php $currentFine = $borrowing->calculateFine(); @endphp
                                @if($currentFine > 0)
                                    <span class="badge bg-warning text-dark" title="Estimasi denda jika dikembalikan sekarang">
                                        Rp {{ number_format($currentFine, 0, ',', '.') }} *
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            @endif
                        </td>
                        <td>
                            @if($borrowing->status === 'borrowed')
                                <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill">
                                    <i class="bi bi-clock me-1"></i> Dipinjam
                                </span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                    <i class="bi bi-check-circle me-1"></i> Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            @if($borrowing->status === 'borrowed')
                            <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Proses pengembalian buku?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success me-1" title="Kembalikan Buku">
                                    <i class="bi bi-arrow-return-left"></i>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('borrowings.destroy', $borrowing->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus catatan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="bi bi-clipboard-x fs-2 d-block mb-2"></i>
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection