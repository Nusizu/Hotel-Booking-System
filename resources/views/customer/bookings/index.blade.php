@extends('layouts.customer')
@section('title', 'Riwayat Booking')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item active">Riwayat Booking</li>
@endsection

@section('content')
<h1 class="h4 fw-semibold mb-3">Riwayat Booking</h1>

<div class="status-pills">
    <a href="{{ route('bookings.index') }}" class="{{ ! $status ? 'active' : '' }}">Semua <span class="count">{{ $counts->sum() }}</span></a>
    @foreach (\App\Models\Booking::STATUSES as $s)
        <a href="{{ route('bookings.index', ['status' => $s]) }}" class="{{ $status === $s ? 'active' : '' }}">{{ ucfirst($s) }} <span class="count">{{ $counts[$s] ?? 0 }}</span></a>
    @endforeach
</div>

@forelse ($bookings as $b)
    <div class="card mb-3"><div class="card-body">
        <div class="row align-items-center g-3">
            <div class="col-lg-5">
                <div class="small text-muted">{{ $b->booking_code }}</div>
                <div class="fw-semibold">{{ $b->room->hotel->name }}</div>
                <div class="small text-muted">{{ $b->room->roomType->name }} - Kamar {{ $b->room->room_number }} - {{ $b->room->hotel->city }}</div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="small text-muted">Menginap</div>
                <div class="small fw-semibold">{{ fdate($b->check_in_date) }} - {{ fdate($b->check_out_date) }}</div>
                <div class="small text-muted">{{ $b->total_nights }} malam</div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="small text-muted">Total</div>
                <div class="fw-semibold">{{ rupiah($b->total_price) }}</div>
                <div>
                    <span class="badge {{ badge_class($b->status) }}">{{ ucfirst($b->status) }}</span>
                    <span class="badge {{ badge_class($b->payment?->status ?? 'pending') }}">{{ $b->payment ? ucfirst($b->payment->status) : 'Belum bayar' }}</span>
                </div>
            </div>
            <div class="col-lg-3 text-lg-end">
                <a href="{{ route('bookings.show', $b) }}" class="btn btn-sm btn-outline-brand">Detail</a>
                <a href="{{ route('invoices.show', $b) }}" class="btn btn-sm btn-outline-secondary" title="Lihat invoice"><i class="bi bi-receipt"></i></a>
                @if ($b->status !== 'cancelled' && $b->payment?->status !== 'paid')
                    <a href="{{ route('payments.create', $b) }}" class="btn btn-sm btn-accent">Bayar</a>
                @endif
            </div>
        </div>
    </div></div>
@empty
    <div class="card"><div class="card-body empty-state">
        <i class="bi bi-calendar-x"></i>
        <h6 class="mt-2 fw-semibold">{{ $status ? 'Tidak ada booking berstatus '.ucfirst($status) : 'Belum ada booking' }}</h6>
        <p class="text-muted small">Mulai cari hotel dan pesan kamar pertama Anda.</p>
        <a href="{{ route('hotels.index') }}" class="btn btn-primary btn-sm">Cari Hotel</a>
    </div></div>
@endforelse

<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
