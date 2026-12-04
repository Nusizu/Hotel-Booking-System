@extends('layouts.customer')
@section('title', $hotel->name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('hotels.index') }}">Hotel</a></li>
    <li class="breadcrumb-item active">{{ $hotel->name }}</li>
@endsection

@section('content')
@php
    $bookQuery = array_filter(['check_in' => $in, 'check_out' => $out]);
@endphp
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <img src="{{ img_src($hotel->img_url) }}" class="detail-cover" alt="{{ $hotel->name }}">
    </div>
    <div class="col-lg-5">
        <div class="card h-100"><div class="card-body">
            <div class="star mb-1">{!! str_repeat('<i class="bi bi-star-fill"></i>', $hotel->star_rating) !!}</div>
            <h1 class="h3 fw-semibold">{{ $hotel->name }}</h1>
            <p class="mb-1"><i class="bi bi-geo-alt-fill text-warning"></i> {{ $hotel->address }}, {{ $hotel->city }}</p>
            @if ($hotel->phone)
                <p class="mb-3"><i class="bi bi-telephone-fill text-warning"></i> {{ $hotel->phone }}</p>
            @endif
            <p class="text-muted">{{ $hotel->description ?: 'Hotel nyaman dengan pelayanan terbaik.' }}</p>
            <hr>
            <form method="GET" action="{{ route('hotels.show', $hotel) }}" data-date-range>
                <label class="form-label">Cek ketersediaan kamar</label>
                <div class="row g-2">
                    <div class="col-5"><input type="date" name="check_in" data-role="in" value="{{ $in }}" min="{{ now()->toDateString() }}" class="form-control" required></div>
                    <div class="col-5"><input type="date" name="check_out" data-role="out" value="{{ $out }}" min="{{ now()->addDay()->toDateString() }}" class="form-control" required></div>
                    <div class="col-2 d-grid"><button class="btn btn-primary" title="Cek"><i class="bi bi-search"></i></button></div>
                </div>
            </form>
        </div></div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h2 class="h5 fw-semibold mb-0">Pilihan Kamar
        @if ($in && $out)<small class="text-muted fw-normal">({{ fdate($in) }} - {{ fdate($out) }})</small>@endif
    </h2>
    @if ($roomTypes->count() > 1)
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="chip-btn js-room-filter active" data-type="all">Semua</button>
            @foreach ($roomTypes as $t)
                <button type="button" class="chip-btn js-room-filter" data-type="{{ $t->id }}">{{ $t->name }}</button>
            @endforeach
        </div>
    @endif
</div>

@forelse ($rooms as $room)
    <div class="card room-card mb-3 room-item" data-type="{{ $room->room_type_id }}">
        <div class="row g-0">
            <div class="col-md-3"><img src="{{ img_src($room->img_url) }}" class="room-img" alt="Kamar {{ $room->room_number }}" loading="lazy"></div>
            <div class="col-md-6"><div class="card-body">
                <h3 class="h6 fw-semibold mb-1">{{ $room->roomType->name }} - Kamar {{ $room->room_number }}</h3>
                <div class="small text-muted mb-2"><i class="bi bi-people"></i> Maks. {{ $room->capacity }} tamu</div>
                @forelse (array_filter(array_map('trim', explode(',', (string) $room->facilities))) as $f)
                    <span class="facility-tag">{{ $f }}</span>
                @empty
                    <span class="small text-muted">Fasilitas belum diisi</span>
                @endforelse
            </div></div>
            <div class="col-md-3 d-flex flex-column justify-content-center align-items-md-end text-md-end p-3 border-start-md">
                <div class="room-price">{{ rupiah($room->price_per_night) }}</div>
                <div class="small text-muted mb-2">per malam</div>
                @if ($room->is_free)
                    <a href="{{ route('bookings.create', ['room' => $room->slug] + $bookQuery) }}" class="btn btn-accent">Pesan Sekarang</a>
                    @if ($in && $out)<span class="small text-success mt-1"><i class="bi bi-check-circle"></i> Tersedia</span>@endif
                @elseif ($room->status !== 'available')
                    <span class="badge bg-danger">Maintenance</span>
                @else
                    <span class="badge bg-secondary">Tidak tersedia di tanggal ini</span>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-warning">Belum ada kamar untuk hotel ini.</div>
@endforelse
@guest
    <p class="small text-muted"><i class="bi bi-info-circle"></i> Anda perlu <a href="{{ route('login') }}">login</a> atau <a href="{{ route('register') }}">daftar</a> untuk memesan kamar.</p>
@endguest
@endsection
