@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Buku</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="title" class="form-label fw-medium small">Judul Buku</label>
                            <input type="text" class="form-control bg-light border-0 py-2 @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $book->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-12">
                            <label for="image_url" class="form-label fw-medium small">URL Gambar Sampul (Opsional)</label>
                            <input type="url" class="form-control bg-light border-0 py-2 @error('image_url') is-invalid @enderror" id="image_url" name="image_url" value="{{ old('image_url', $book->image_url) }}" placeholder="https://example.com/cover.jpg">
                            @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="author" class="form-label fw-medium small">Penulis</label>
                            <input type="text" class="form-control bg-light border-0 py-2 @error('author') is-invalid @enderror" id="author" name="author" value="{{ old('author', $book->author) }}" required>
                            @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="isbn" class="form-label fw-medium small">ISBN (Opsional)</label>
                            <input type="text" class="form-control bg-light border-0 py-2 @error('isbn') is-invalid @enderror" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}">
                            @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="published_year" class="form-label fw-medium small">Tahun Terbit</label>
                            <input type="number" class="form-control bg-light border-0 py-2 @error('published_year') is-invalid @enderror" id="published_year" name="published_year" value="{{ old('published_year', $book->published_year) }}" required>
                            @error('published_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="stock" class="form-label fw-medium small">Stok</label>
                            <input type="number" class="form-control bg-light border-0 py-2 @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $book->stock) }}" required min="0">
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-3 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4 fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i> Perbarui Buku
                        </button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary px-4 fw-bold">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
