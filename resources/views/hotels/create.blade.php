@extends('layouts.admin')
@section('title', 'Tambah Hotel')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.hotels.index') }}">Data Hotels</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection
@section('content')
<div class="row"><div class="col-xl-8">
<form method="POST" action="{{ route('admin.hotels.store') }}" enctype="multipart/form-data" class="card form-card needs-validation js-once">
    @csrf
    <div class="card-header"><span><i class="bi bi-pencil-square me-1"></i> Form Hotel</span><a href="{{ route('admin.hotels.index') }}" class="btn btn-sm btn-light">Kembali</a></div>
    <div class="card-body">
        @include('hotels._form')
    </div>
    <div class="card-footer bg-white d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.hotels.index') }}" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
</div></div>
@endsection
