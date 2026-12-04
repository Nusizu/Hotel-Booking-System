@extends('layouts.customer')
@section('title', 'Pembayaran')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Riwayat Booking</a></li>
    <li class="breadcrumb-item active">Pembayaran {{ $booking->booking_code }}</li>
@endsection

@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
    <div class="card"><div class="card-body p-4">
        <h1 class="h5 fw-semibold mb-3">Pembayaran Booking {{ $booking->booking_code }}</h1>

        <div class="d-flex gap-3 mb-3">
            <img src="{{ img_src($booking->room->img_url) }}" alt="" style="width:96px;height:72px;object-fit:cover;border-radius:.6rem">
            <div>
                <div class="fw-semibold">{{ $booking->room->hotel->name }}</div>
                <div class="small text-muted">{{ $booking->room->roomType->name }} - Kamar {{ $booking->room->room_number }}</div>
                <div class="small text-muted">{{ fdate($booking->check_in_date) }} - {{ fdate($booking->check_out_date) }} ({{ $booking->total_nights }} malam)</div>
            </div>
        </div>

        <div class="total-box d-flex justify-content-between align-items-center mb-4">
            <span>Total yang harus dibayar</span>
            <span class="fs-4 fw-semibold text-primary">{{ rupiah($booking->total_price) }}</span>
        </div>

        <form method="POST" action="{{ route('payments.store', $booking) }}" class="js-once">
            @csrf
            <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
            <div class="row g-2 mb-3">
                @foreach (\App\Models\Payment::METHODS as $value => $label)
                    <div class="col-sm-4">
                        <input type="radio" class="btn-check" name="payment_method" id="m-{{ $value }}" value="{{ $value }}" @checked(old('payment_method', 'transfer') == $value) required>
                        <label class="btn btn-outline-brand w-100 py-3" for="m-{{ $value }}">
                            <i class="bi {{ ['transfer' => 'bi-bank', 'ewallet' => 'bi-phone', 'cash' => 'bi-cash-stack'][$value] }} d-block fs-4"></i>{{ $label }}
                        </label>
                    </div>
                @endforeach
            </div>
            @error('payment_method')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
            <p class="text-muted small"><i class="bi bi-info-circle"></i> Ini adalah pembayaran simulasi. Tidak ada transaksi uang yang sebenarnya.</p>
            <div class="d-flex gap-2">
                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-secondary">Bayar Nanti</a>
                <button type="submit" class="btn btn-accent px-4">Bayar Sekarang</button>
            </div>
        </form>
    </div></div>
</div></div>
@endsection
