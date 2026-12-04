@extends('layouts.auth')
@section('title', 'Daftar')
@section('content')
<div class="card"><div class="card-body p-4">
    <h4 class="fw-semibold mb-1">Buat akun baru</h4>
    <p class="text-muted small mb-4">Daftar gratis untuk mulai memesan kamar.</p>
    <form method="POST" action="{{ route('register.process') }}" class="js-once">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Masukkan nama lengkap" required autofocus>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">No. WhatsApp <span class="text-danger">*</span></label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="08123456789" required>
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-sm-6 mb-3">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6 mb-3">
                <label class="form-label">Ulangi Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
    </form>
    <p class="text-center mt-3 mb-0 small">Sudah punya akun? <a href="{{ route('login') }}" class="fw-600">Login</a></p>
</div></div>
@endsection
