<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Hotel System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/customer.css') }}" rel="stylesheet">
</head>
<body>
<div class="auth-page">
    <section class="auth-brand">
        <a href="{{ route('home') }}" class="text-white text-decoration-none fs-4 fw-semibold"><i class="bi bi-building text-warning"></i> Hotel System</a>
        <h2 class="fw-semibold mt-4">Pesan hotel favoritmu dengan mudah</h2>
        <ul>
            <li><i class="bi bi-check-circle-fill"></i> Cari hotel dan kamar sesuai budget</li>
            <li><i class="bi bi-check-circle-fill"></i> Cek ketersediaan kamar langsung</li>
            <li><i class="bi bi-check-circle-fill"></i> Invoice PDF dan notifikasi WhatsApp</li>
        </ul>
    </section>
    <section class="auth-form">
        <div class="inner">
            <a href="{{ route('home') }}" class="small text-decoration-none d-inline-block mb-3"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
            @include('partials.flash')
            @yield('content')
        </div>
    </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/customer.js') }}"></script>
</body>
</html>
