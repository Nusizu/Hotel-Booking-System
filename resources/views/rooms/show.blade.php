@extends('layouts.admin')
@section('title', 'Detail Kamar')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.rooms.index') }}">Data Rooms</a></li>
    <li class="breadcrumb-item active">Kamar {{ $row->room_number }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <img src="{{ img_src($row->img_url) }}" class="detail-img" alt="">
            <div class="card-body">
                <h5 class="fw-semibold mb-0">{{ $row->roomType->name }} - Kamar {{ $row->room_number }}</h5>
                <div class="text-muted small mb-3">{{ $row->hotel->name }}, {{ $row->hotel->city }}</div>
                <dl class="detail-list mb-3">
                    <dt>Harga per Malam</dt><dd class="fw-semibold">{{ rupiah($row->price_per_night) }}</dd>
                    <dt>Kapasitas</dt><dd>{{ $row->capacity }} tamu</dd>
                    <dt>Status</dt><dd><span class="badge {{ badge_class($row->status) }}">{{ ucfirst($row->status) }}</span></dd>
                    <dt>Fasilitas</dt>
                    <dd class="mb-0">
                        @forelse (array_filter(array_map('trim', explode(',', (string) $row->facilities))) as $f)
                            <span class="badge bg-light text-dark border">{{ $f }}</span>
                        @empty - @endforelse
                    </dd>
                </dl>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.rooms.edit', $row) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit Kamar</a>
                    <a href="{{ route('admin.hotels.show', $row->hotel) }}" class="btn btn-outline-secondary">Lihat Hotel</a>
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-light">Kembali</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Riwayat Booking Kamar Ini (10 terbaru)</div>
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead><tr><th>Kode</th><th>Customer</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td>{{ $b->booking_code }}</td>
                            <td>{{ $b->user->name }}</td>
                            <td>{{ fdate($b->check_in_date) }}</td>
                            <td>{{ fdate($b->check_out_date) }}</td>
                            <td>{{ rupiah($b->total_price) }}</td>
                            <td><span class="badge {{ badge_class($b->status) }}">{{ ucfirst($b->status) }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-icon btn-outline-info"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-row">Belum ada booking untuk kamar ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
