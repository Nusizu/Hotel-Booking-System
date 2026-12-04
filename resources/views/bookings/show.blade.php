@extends('layouts.admin')
@section('title', 'Detail Booking')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Data Bookings</a></li>
    <li class="breadcrumb-item active">{{ $booking->booking_code }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>{{ $booking->booking_code }}</span>
                <span>
                    <span class="badge {{ badge_class($booking->status) }}">{{ ucfirst($booking->status) }}</span>
                    <span class="badge {{ badge_class($booking->payment?->status ?? 'pending') }}">{{ $booking->payment ? ucfirst($booking->payment->status) : 'Belum bayar' }}</span>
                </span>
            </div>
            <div class="card-body">
                <dl class="row detail-list mb-0">
                    <dt class="col-sm-4">Customer</dt><dd class="col-sm-8"><a href="{{ route('admin.users.show', $booking->user) }}">{{ $booking->user->name }}</a> ({{ $booking->user->email }})</dd>
                    <dt class="col-sm-4">Nama Tamu</dt><dd class="col-sm-8">{{ $booking->guest_name }} - {{ $booking->guest_phone }}</dd>
                    <dt class="col-sm-4">Hotel</dt><dd class="col-sm-8"><a href="{{ route('admin.hotels.show', $booking->room->hotel) }}">{{ $booking->room->hotel->name }}</a>, {{ $booking->room->hotel->city }}</dd>
                    <dt class="col-sm-4">Kamar</dt><dd class="col-sm-8"><a href="{{ route('admin.rooms.show', $booking->room) }}">{{ $booking->room->roomType->name }} ({{ $booking->room->room_number }})</a></dd>
                    <dt class="col-sm-4">Check-in</dt><dd class="col-sm-8">{{ fdate($booking->check_in_date) }}</dd>
                    <dt class="col-sm-4">Check-out</dt><dd class="col-sm-8">{{ fdate($booking->check_out_date) }} ({{ $booking->total_nights }} malam)</dd>
                    <dt class="col-sm-4">Total Harga</dt><dd class="col-sm-8 fw-semibold fs-5 text-primary">{{ rupiah($booking->total_price) }}</dd>
                    <dt class="col-sm-4">Pembayaran</dt>
                    <dd class="col-sm-8">
                        @if ($booking->payment)
                            {{ \App\Models\Payment::METHODS[$booking->payment->payment_method] }} -
                            <a href="{{ route('admin.payments.show', $booking->payment) }}">{{ $booking->payment->invoice_number }}</a>
                            @if ($booking->payment->paid_at)<div class="small text-muted">Dibayar {{ fdate($booking->payment->paid_at) }}</div>@endif
                        @else
                            Belum ada pembayaran.
                            <a href="{{ route('admin.payments.create') }}">Tambah pembayaran</a>
                        @endif
                    </dd>
                    <dt class="col-sm-4">Catatan</dt><dd class="col-sm-8 mb-0">{{ $booking->notes ?: '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card"><div class="card-body d-grid gap-2">
            <a href="{{ $booking->whatsapp_customer_url }}" target="_blank" rel="noopener" class="btn btn-success"><i class="bi bi-whatsapp"></i> Kirim WhatsApp ke Tamu</a>
            <a href="{{ route('invoices.show', $booking) }}" target="_blank" class="btn btn-outline-primary"><i class="bi bi-receipt"></i> Lihat Invoice</a>
            <a href="{{ route('invoices.download', $booking) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export Invoice PDF</a>
            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit Booking</a>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-light">Kembali</a>
        </div></div>
    </div>
</div>
@endsection
