@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Catat Peminjaman Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('borrowings.store') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label for="book_id" class="form-label fw-medium small">Pilih Buku</label>
                            <select name="book_id" id="book_id" class="form-select bg-light border-0 py-2 @error('book_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Buku yang Tersedia --</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->title }} (Stok: {{ $book->stock }})
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="member_id" class="form-label fw-medium small">Pilih Anggota</label>
                            <select name="member_id" id="member_id" class="form-select bg-light border-0 py-2 @error('member_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Anggota Peminjam --</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id', request('member_id')) == $member->id ? 'selected' : '' }}>
                                        {{ $member->name }} ({{ $member->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="borrow_date" class="form-label fw-medium small">Tanggal Pinjam</label>
                            <input type="date" name="borrow_date" id="borrow_date" class="form-control bg-light border-0 py-2 @error('borrow_date') is-invalid @enderror" value="{{ old('borrow_date', date('Y-m-d')) }}" required>
                            @error('borrow_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="duration" class="form-label fw-medium small">Durasi Pinjam (Hari)</label>
                            <input type="number" name="duration" id="duration" class="form-control bg-light border-0 py-2 @error('duration') is-invalid @enderror" value="{{ old('duration', 7) }}" min="1" required>
                            <div class="form-text small text-muted">Buku harus dikembalikan dalam jangka waktu ini untuk menghindari denda.</div>
                            @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                            <i class="bi bi-check-circle me-2"></i> Konfirmasi Pinjam
                        </button>
                        <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary px-4 fw-bold">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
