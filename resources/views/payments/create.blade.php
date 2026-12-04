@extends('layouts.admin')
@section('title', 'Tambah Pembayaran')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Payments</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection
@section('content')
<div class="row"><div class="col-xl-7">
<form method="POST" action="{{ route('admin.payments.store') }}" class="card form-card needs-validation js-once">
    @csrf
    <div class="card-header"><span><i class="bi bi-pencil-square me-1"></i> Form Pembayaran</span><a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-light">Kembali</a></div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Booking <span class="text-danger">*</span></label>
            <select name="booking_id" class="form-select @error('booking_id') is-invalid @enderror" required autofocus>
                <option value="">-- Pilih Booking (belum ada pembayaran) --</option>
                @foreach ($bookings as $b)
                    <option value="{{ $b->id }}" @selected(old('booking_id') == $b->id)>{{ $b->booking_code }} - {{ $b->user->name }} - {{ $b->room->hotel->name }} - {{ rupiah($b->total_price) }}</option>
                @endforeach
            </select>
            @error('booking_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($bookings->isEmpty())<div class="form-text text-warning">Semua booking aktif sudah memiliki pembayaran.</div>@endif
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                    @foreach (\App\Models\Payment::METHODS as $v => $l)
                        <option value="{{ $v }}" @selected(old('payment_method') == $v)>{{ $l }}</option>
                    @endforeach
                </select>
                @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach (\App\Models\Payment::STATUSES as $s)
                        <option value="{{ $s }}" @selected(old('status', 'pending') == $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <p class="text-muted small mb-0"><i class="bi bi-info-circle"></i> Jumlah diambil otomatis dari total harga booking. Status Paid akan mengonfirmasi booking.</p>
    </div>
    <div class="card-footer bg-white d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.payments.index') }}" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
</div></div>
@endsection
