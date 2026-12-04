@extends('layouts.admin')
@section('title', 'Data Users')
@section('content')
<div class="page-head">
    <div><h2>Data Users</h2><p>Kelola akun admin dan customer</p></div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
</div>
<div class="card"><div class="card-body">
    <div class="dt-toolbar"><select class="form-select form-select-sm js-dt-filter" data-table="#tbl-users" data-col="5"><option value="">Role: Semua</option><option value="Admin">Admin</option><option value="Customer">Customer</option></select></div>
    <div class="table-responsive">
    <table id="tbl-users" class="table table-modern align-middle datatable w-100">
        <thead><tr><th>No</th><th>Foto</th><th>Nama</th><th>Email</th><th>WhatsApp</th><th>Role</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        @foreach ($users as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><img src="{{ img_src($row->img_url) }}" class="thumb-round" alt=""></td><td><span class="fw-semibold">{{ $row->name }}</span></td><td>{{ $row->email }}</td><td>{{ $row->phone }}</td><td><span class="badge {{ $row->role === 'admin' ? 'bg-primary' : 'bg-info text-dark' }}">{{ ucfirst($row->role) }}</span></td>
                <td class="text-center text-nowrap">
                    <a href="{{ route('admin.users.show', $row->id) }}" class="btn btn-icon btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.users.edit', $row->id) }}" class="btn btn-icon btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.users.destroy', $row->id) }}" class="d-inline js-confirm" data-message="Arsipkan data &quot;{{ $row->name }}&quot;? Data tidak akan tampil lagi di sistem.">
                        @csrf @method('DELETE')
                        <button class="btn btn-icon btn-outline-danger" title="Arsipkan"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div></div>
@endsection
