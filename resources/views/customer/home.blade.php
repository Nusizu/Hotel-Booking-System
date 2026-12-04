@extends('layouts.customer')
@section('title', 'Home')

@section('hero')
<section class="hero">
    <div class="container">
        <h1>Temukan Penginapan Terbaik<br>untuk Perjalanan Anda</h1>
        <p class="lead mt-3 mb-0">Cari hotel, cek ketersediaan kamar, dan pesan dalam hitungan menit. Invoice dan konfirmasi langsung ke WhatsApp.</p>
    </div>
</section>
<div class="container">
    <div class="card search-card"><div class="card-body p-3 p-lg-4">
        @include('partials.search-form')
    </div></div>
</div>
@endsection

@section('content')
@if ($cities->isNotEmpty())
<section class="section pb-0">
    <h2 class="section-title">Destinasi Populer</h2>
    <p class="section-sub">Pilih kota tujuan Anda</p>
    <div class="d-flex flex-wrap gap-2">
        @foreach ($cities as $city)
            <a href="{{ route('hotels.index', ['city' => $city]) }}" class="city-chip"><i class="bi bi-geo-alt-fill text-warning"></i> {{ $city }}</a>
        @endforeach
    </div>
</section>
@endif

<section class="section">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <h2 class="section-title">Hotel Pilihan</h2>
            <p class="section-sub mb-3">Hotel dengan rating terbaik untuk Anda</p>
        </div>
        <a href="{{ route('hotels.index') }}" class="btn btn-outline-brand btn-sm mb-3">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        @forelse ($featured as $hotel)
            <div class="col-md-6 col-lg-4">@include('partials.hotel-card', ['hotel' => $hotel])</div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada hotel yang tersedia.</div></div>
        @endforelse
    </div>
</section>

<section class="section">
    <h2 class="section-title text-center">Cara Memesan</h2>
    <p class="section-sub text-center">Tiga langkah mudah menuju kamar impian</p>
    <div class="row g-3 text-center">
        <div class="col-md-4"><div class="card h-100 feature-box">
            <span class="step-num mx-auto">1</span><h6 class="fw-semibold">Cari Hotel</h6>
            <p class="small text-muted mb-0">Cari berdasarkan kota, tanggal, jumlah tamu, dan budget.</p>
        </div></div>
        <div class="col-md-4"><div class="card h-100 feature-box">
            <span class="step-num mx-auto">2</span><h6 class="fw-semibold">Pilih &amp; Pesan Kamar</h6>
            <p class="small text-muted mb-0">Cek ketersediaan, isi data tamu, lalu lakukan booking.</p>
        </div></div>
        <div class="col-md-4"><div class="card h-100 feature-box">
            <span class="step-num mx-auto">3</span><h6 class="fw-semibold">Bayar &amp; Dapatkan Invoice</h6>
            <p class="small text-muted mb-0">Unduh invoice PDF dan hubungi hotel lewat WhatsApp.</p>
        </div></div>
    </div>
</section>

<section class="section pt-0">
    <div class="row g-3 text-center">
        <div class="col-4"><div class="card feature-box"><div class="fs-3 fw-semibold text-primary">{{ fnumber($stats['hotels']) }}</div><div class="small text-muted">Hotel</div></div></div>
        <div class="col-4"><div class="card feature-box"><div class="fs-3 fw-semibold text-primary">{{ fnumber($stats['rooms']) }}</div><div class="small text-muted">Kamar</div></div></div>
        <div class="col-4"><div class="card feature-box"><div class="fs-3 fw-semibold text-primary">{{ fnumber($stats['cities']) }}</div><div class="small text-muted">Kota</div></div></div>
    </div>
</section>
@endsection
