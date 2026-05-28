@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('member.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Membaca: {{ $book->title }}</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-lg overflow-hidden">
                <div class="card-header bg-white py-4 border-0">
                    <h1 class="h2 fw-bold text-center mb-1">{{ $book->title }}</h1>
                    <p class="text-muted text-center mb-0">Oleh {{ $book->author }} ({{ $book->published_year }})</p>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">
                    <div class="book-content lh-lg" style="font-size: 1.1rem; text-align: justify; white-space: pre-line;">
                        {!! nl2br(e($book->content)) !!}
                    </div>
                </div>
                <div class="card-footer bg-light py-3 border-0 text-center">
                    <p class="small text-muted mb-0">Anda sedang membaca koleksi digital ModernLib.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .book-content {
        font-family: 'Georgia', serif;
        color: #2d3748;
    }
    body {
        background-color: #f1f5f9;
    }
</style>
@endsection
