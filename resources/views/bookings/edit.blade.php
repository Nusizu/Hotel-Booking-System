@extends('layouts.admin')
@section('title', 'Edit Booking')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Data Bookings</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="row"><div class="col-xl-9">
<form method="POST" action="{{ route('admin.bookings.update', $row) }}" class="card form-card needs-validation js-once">
    @csrf @method('PUT')
    <div class="card-header"><span><i class="bi bi-pencil-square me-1"></i> Form Booking</span><a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-light">Kembali</a></div>
    <div class="card-body">
        @include('bookings._form')
    </div>
    <div class="card-footer bg-white d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
</div></div>
@endsection
