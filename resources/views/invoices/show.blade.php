@extends('layouts.customer')
@section('title', 'Invoice '.$booking->booking_code)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Riwayat Booking</a></li>
    <li class="breadcrumb-item active">Invoice {{ $booking->booking_code }}</li>
@endsection

@section('content')
@php
    $paid = $booking->payment?->status === 'paid';
    $cancelled = $booking->status === 'cancelled';
    [$stampClass, $stampText] = $cancelled ? ['cancelled', 'DIBATALKAN'] : ($paid ? ['paid', 'LUNAS'] : ['unpaid', 'BELUM DIBAYAR']);
@endphp
<div class="d-flex flex-wrap gap-2 justify-content-end mb-3 no-print">
    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-secondary me-auto"><i class="bi bi-arrow-left"></i> Kembali</a>
    @if (! $paid && ! $cancelled)
        <a href="{{ route('payments.create', $booking) }}" class="btn btn-accent">Bayar Sekarang</a>
    @endif
    <button type="button" class="btn btn-outline-brand" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
    <a href="{{ route('invoices.download', $booking) }}" class="btn btn-primary"><i class="bi bi-file-earmark-pdf"></i> Unduh PDF</a>
</div>

<div class="invoice-sheet">
    <span class="invoice-stamp {{ $stampClass }}">{{ $stampText }}</span>

    <div class="mb-4">
        <h1 class="h3 fw-semibold text-primary mb-0">INVOICE</h1>
        <div class="text-muted"><i class="bi bi-building"></i> Hotel System</div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="small text-muted">Ditagihkan kepada</div>
            <div class="fw-semibold">{{ $booking->guest_name }}</div>
            <div class="small">{{ $booking->guest_phone }}</div>
            <div class="small">{{ $booking->user->email }}</div>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="small text-muted">No. Invoice</div>
            <div class="fw-semibold">{{ $booking->payment->invoice_number ?? 'Belum diterbitkan' }}</div>
            <div class="small text-muted mt-2">Kode Booking</div>
            <div class="fw-semibold">{{ $booking->booking_code }}</div>
            <div class="small text-muted mt-2">Tanggal Booking</div>
            <div>{{ fdate($booking->created_at) }}</div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table invoice-table align-middle">
            <thead><tr><th>Deskripsi</th><th>Check-in</th><th>Check-out</th><th class="text-end">Malam</th><th class="text-end">Harga / Malam</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
                <tr>
                    <td><div class="fw-semibold">{{ $booking->room->hotel->name }}</div><div class="small text-muted">{{ $booking->room->roomType->name }} - Kamar {{ $booking->room->room_number }}</div></td>
                    <td>{{ fdate($booking->check_in_date) }}</td>
                    <td>{{ fdate($booking->check_out_date) }}</td>
                    <td class="text-end">{{ $booking->total_nights }}</td>
                    <td class="text-end">{{ rupiah($booking->room->price_per_night) }}</td>
                    <td class="text-end">{{ rupiah($booking->total_price) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr><td colspan="5" class="text-end fw-semibold">Total</td><td class="text-end fw-semibold fs-5 text-primary">{{ rupiah($booking->total_price) }}</td></tr>
            </tfoot>
        </table>
    </div>

    <div class="total-box">
        <div class="row g-2">
            <div class="col-md-4"><div class="small text-muted">Status Booking</div><span class="badge {{ badge_class($booking->status) }}">{{ ucfirst($booking->status) }}</span></div>
            <div class="col-md-4">
                <div class="small text-muted">Status Pembayaran</div>
                @if ($booking->payment)
                    <span class="badge {{ badge_class($booking->payment->status) }}">{{ ucfirst($booking->payment->status) }}</span>
                @else
                    <span class="badge bg-warning text-dark">Belum bayar</span>
                @endif
            </div>
            <div class="col-md-4">
                <div class="small text-muted">Metode / Waktu Bayar</div>
                @if ($booking->payment)
                    {{ \App\Models\Payment::METHODS[$booking->payment->payment_method] }}@if ($booking->payment->paid_at), {{ fdate($booking->payment->paid_at) }}@endif
                @else
                    -
                @endif
            </div>
        </div>
    </div>

    <p class="text-muted small mt-4 mb-0">Terima kasih telah memesan di Hotel System. Simpan invoice ini sebagai bukti pemesanan.</p>
</div>
@endsection
