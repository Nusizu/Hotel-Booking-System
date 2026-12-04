@extends('layouts.admin')
@section('title', 'Edit Pembayaran')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Payments</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="row"><div class="col-xl-7">
<form method="POST" action="{{ route('admin.payments.update', $row) }}" class="card form-card needs-validation js-once">
    @csrf @method('PUT')
    <div class="card-header"><span><i class="bi bi-pencil-square me-1"></i> Edit Pembayaran</span><a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-light">Kembali</a></div>
    <div class="card-body">
        <div class="total-box mb-3 p-3 rounded" style="background:#eef3fa">
            <div class="fw-semibold">{{ $row->invoice_number }}</div>
            <div class="small text-muted">{{ $row->booking->booking_code }} - {{ $row->booking->user->name }} - <strong>{{ rupiah($row->amount) }}</strong></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                <select name="payment_method" class="form-select" required autofocus>
                    @foreach (\App\Models\Payment::METHODS as $v => $l)
                        <option value="{{ $v }}" @selected(old('payment_method', $row->payment_method) == $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    @foreach (\App\Models\Payment::STATUSES as $s)
                        <option value="{{ $s }}" @selected(old('status', $row->status) == $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.payments.index') }}" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
</div></div>
@endsection
