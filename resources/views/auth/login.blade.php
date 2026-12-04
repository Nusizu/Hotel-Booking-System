@extends('layouts.auth')
@section('title', 'Login')
@section('content')
<div class="card"><div class="card-body p-4">
    <h4 class="fw-semibold mb-1">Selamat datang kembali</h4>
    <p class="text-muted small mb-4">Masuk untuk melanjutkan pemesanan Anda.</p>
    <form method="POST" action="{{ route('login.process') }}" class="js-once">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Password <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="password" id="login-pass" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                <button type="button" class="btn btn-outline-secondary js-toggle-pass" data-target="#login-pass" tabindex="-1"><i class="bi bi-eye"></i></button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
    </form>
    <p class="text-center mt-3 mb-0 small">Belum punya akun? <a href="{{ route('register') }}" class="fw-600">Daftar sekarang</a></p>
</div></div>
@endsection
