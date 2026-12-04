@extends('layouts.admin')
@section('title', 'Edit Pengguna')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Data Users</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="row"><div class="col-xl-8">
<form method="POST" action="{{ route('admin.users.update', $row) }}" enctype="multipart/form-data" class="card form-card needs-validation js-once">
    @csrf @method('PUT')
    <div class="card-header"><span><i class="bi bi-pencil-square me-1"></i> Form Pengguna</span><a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light">Kembali</a></div>
    <div class="card-body">
        @include('users._form')
    </div>
    <div class="card-footer bg-white d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.users.index') }}" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
</div></div>
@endsection
