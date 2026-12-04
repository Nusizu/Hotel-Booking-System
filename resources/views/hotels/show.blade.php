@extends('layouts.admin')
@section('title', 'Detail Hotel')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.hotels.index') }}">Data Hotels</a></li>
    <li class="breadcrumb-item active">{{ $hotel->name }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <img src="{{ img_src($hotel->img_url) }}" class="detail-img" alt="{{ $hotel->name }}">
            <div class="card-body">
                <div class="text-warning mb-1">{!! str_repeat('<i class="bi bi-star-fill"></i>', $hotel->star_rating) !!}</div>
                <h5 class="fw-semibold">{{ $hotel->name }}</h5>
                <dl class="detail-list mb-3">
                    <dt>Kota</dt><dd>{{ $hotel->city }}</dd>
                    <dt>Alamat</dt><dd>{{ $hotel->address }}</dd>
                    <dt>Telepon / WhatsApp</dt><dd>{{ $hotel->phone ?: '-' }}</dd>
                    <dt>Deskripsi</dt><dd class="mb-0">{{ $hotel->description ?: '-' }}</dd>
                </dl>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit Hotel</a>
                    <a href="{{ route('hotels.show', $hotel) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary"><i class="bi bi-globe"></i> Lihat di Website</a>
                    <a href="{{ route('admin.hotels.index') }}" class="btn btn-light">Kembali</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="card mini-stat"><i class="bi bi-door-open"></i><div><div class="v">{{ $rooms->count() }}</div><div class="l">Kamar</div></div></div></div>
            <div class="col-md-4"><div class="card mini-stat"><i class="bi bi-calendar-check"></i><div><div class="v">{{ fnumber($bookingsCount) }}</div><div class="l">Total Booking</div></div></div></div>
            <div class="col-md-4"><div class="card mini-stat"><i class="bi bi-cash-coin"></i><div><div class="v">{{ rupiah($revenue) }}</div><div class="l">Pendapatan (Paid)</div></div></div></div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftar Kamar</span>
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kamar</a>
            </div>
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead><tr><th>Gambar</th><th>No.</th><th>Tipe</th><th>Harga / Malam</th><th>Kapasitas</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td><img src="{{ img_src($room->img_url) }}" class="thumb" alt=""></td>
                            <td class="fw-semibold">{{ $room->room_number }}</td>
                            <td>{{ $room->roomType->name }}</td>
                            <td>{{ rupiah($room->price_per_night) }}</td>
                            <td>{{ $room->capacity }} tamu</td>
                            <td><span class="badge {{ badge_class($room->status) }}">{{ ucfirst($room->status) }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.rooms.show', $room) }}" class="btn btn-icon btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-row">Hotel ini belum memiliki kamar.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
