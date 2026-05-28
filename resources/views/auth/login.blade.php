@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-white text-center py-4 border-0">
                <h4 class="fw-bold text-primary mb-0"><i class="bi bi-person-lock me-2"></i>Login Perpustakaan</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label text-muted small fw-bold text-uppercase">Email Address</label>
                        <div class="input-group border rounded">
                            <span class="input-group-text bg-transparent border-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" id="email" class="form-control border-0 bg-transparent @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="admin@example.com">
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label text-muted small fw-bold text-uppercase">Password</label>
                        <div class="input-group border rounded">
                            <span class="input-group-text bg-transparent border-0"><i class="bi bi-key text-muted"></i></span>
                            <input type="password" name="password" id="password" class="form-control border-0 bg-transparent" required placeholder="••••••••">
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary py-2 fw-bold shadow-sm">
                            Masuk Ke Sistem <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center mt-4">
            <p class="text-muted small">Hubungi petugas jika Anda lupa password.</p>
        </div>
    </div>
</div>
@endsection
