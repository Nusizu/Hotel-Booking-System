@extends('layouts.customer')
@section('title', 'Detail Booking')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Riwayat Booking</a></li>
    <li class="breadcrumb-item active">{{ $booking->booking_code }}</li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-3"><div class="card-body p-4">
            @include('partials.booking-steps', ['booking' => $booking])
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <div class="small text-muted">Kode Booking</div>
                    <h1 class="h4 fw-semibold mb-0">{{ $booking->booking_code }}</h1>
                </div>
                <div>
                    <span class="badge {{ badge_class($booking->status) }} fs-6">{{ ucfirst($booking->status) }}</span>
                </div>
            </div>
            <dl class="row detail-list mb-0">
                <dt class="col-sm-4">Hotel</dt><dd class="col-sm-8">{{ $booking->room->hotel->name }}, {{ $booking->room->hotel->city }}</dd>
                <dt class="col-sm-4">Kamar</dt><dd class="col-sm-8">{{ $booking->room->roomType->name }} (No. {{ $booking->room->room_number }})</dd>
                <dt class="col-sm-4">Nama Tamu</dt><dd class="col-sm-8">{{ $booking->guest_name }} - {{ $booking->guest_phone }}</dd>
                <dt class="col-sm-4">Check-in</dt><dd class="col-sm-8">{{ fdate($booking->check_in_date) }}</dd>
                <dt class="col-sm-4">Check-out</dt><dd class="col-sm-8">{{ fdate($booking->check_out_date) }} ({{ $booking->total_nights }} malam)</dd>
                <dt class="col-sm-4">Catatan</dt><dd class="col-sm-8">{{ $booking->notes ?: '-' }}</dd>
                <dt class="col-sm-4">Pembayaran</dt>
                <dd class="col-sm-8">
                    @if ($booking->payment)
                        <span class="badge {{ badge_class($booking->payment->status) }}">{{ ucfirst($booking->payment->status) }}</span>
                        {{ \App\Models\Payment::METHODS[$booking->payment->payment_method] }}
                        <div class="small text-muted">{{ $booking->payment->invoice_number }}@if ($booking->payment->paid_at) - dibayar {{ fdate($booking->payment->paid_at) }}@endif</div>
                    @else
                        <span class="badge bg-warning text-dark">Belum bayar</span>
                    @endif
                </dd>
            </dl>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body">
            <div class="total-box mb-3 text-center">
                <div class="small text-muted">Total Pembayaran</div>
                <div class="fs-4 fw-semibold text-primary">{{ rupiah($booking->total_price) }}</div>
            </div>
            <div class="d-grid gap-2">
                @if ($booking->status !== 'cancelled' && $booking->payment?->status !== 'paid')
                    <a href="{{ route('payments.create', $booking) }}" class="btn btn-accent">Bayar Sekarang</a>
                @endif
                <a href="{{ route('invoices.show', $booking) }}" class="btn btn-primary"><i class="bi bi-receipt"></i> Lihat Invoice</a>
                <a href="{{ route('invoices.download', $booking) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Unduh PDF</a>
                @if ($booking->whatsapp_hotel_url)
                    <a href="{{ $booking->whatsapp_hotel_url }}" target="_blank" rel="noopener" class="btn btn-success"><i class="bi bi-whatsapp"></i> Hubungi Hotel</a>
                @endif
                @if ($booking->status === 'pending')
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">
                        @csrf
                        <button class="btn btn-outline-secondary w-100">Batalkan Booking</button>
                    </form>
                @endif
            </div>
        </div></div>
        <a href="{{ route('bookings.index') }}" class="btn btn-link"><i class="bi bi-arrow-left"></i> Kembali ke riwayat</a>
    </div>
</div>
@endsection
