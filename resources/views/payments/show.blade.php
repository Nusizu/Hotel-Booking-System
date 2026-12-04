@extends('layouts.admin')
@section('title', 'Detail Pembayaran')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Payments</a></li>
    <li class="breadcrumb-item active">{{ $payment->invoice_number }}</li>
@endsection
@section('content')
<div class="row"><div class="col-lg-8">
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ $payment->invoice_number }}</span>
        <span class="badge {{ badge_class($payment->status) }}">{{ ucfirst($payment->status) }}</span>
    </div>
    <div class="card-body">
        <dl class="row detail-list mb-3">
            <dt class="col-sm-4">Kode Booking</dt><dd class="col-sm-8"><a href="{{ route('admin.bookings.show', $payment->booking) }}">{{ $payment->booking->booking_code }}</a></dd>
            <dt class="col-sm-4">Customer</dt><dd class="col-sm-8">{{ $payment->booking->user->name }}</dd>
            <dt class="col-sm-4">Hotel &amp; Kamar</dt><dd class="col-sm-8">{{ $payment->booking->room->hotel->name }} - {{ $payment->booking->room->roomType->name }} ({{ $payment->booking->room->room_number }})</dd>
            <dt class="col-sm-4">Metode</dt><dd class="col-sm-8">{{ \App\Models\Payment::METHODS[$payment->payment_method] }}</dd>
            <dt class="col-sm-4">Jumlah</dt><dd class="col-sm-8 fw-semibold fs-5 text-primary">{{ rupiah($payment->amount) }}</dd>
            <dt class="col-sm-4">Dibayar Pada</dt><dd class="col-sm-8 mb-0">{{ $payment->paid_at ? fdate($payment->paid_at).' '.$payment->paid_at->format('H:i') : '-' }}</dd>
        </dl>
        <a href="{{ route('admin.payments.edit', $payment) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
        <a href="{{ route('invoices.download', $payment->booking) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Invoice PDF</a>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-light">Kembali</a>
    </div>
</div>
</div></div>
@endsection
