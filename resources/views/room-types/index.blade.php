@extends('layouts.admin')
@section('title', 'Data Room Types')
@section('content')
<div class="page-head">
    <div><h2>Data Room Types</h2><p>Kelola tipe kamar (Standard, Deluxe, Suite, dll.)</p></div>
    <a href="{{ route('admin.room-types.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Tipe Kamar</a>
</div>
<div class="card"><div class="card-body">
    
    <div class="table-responsive">
    <table id="tbl-room-types" class="table table-modern align-middle datatable w-100">
        <thead><tr><th>No</th><th>Nama</th><th>Kapasitas</th><th>Deskripsi</th><th>Jumlah Kamar</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        @foreach ($roomTypes as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><span class="fw-semibold">{{ $row->name }}</span></td><td>{{ $row->capacity }} tamu</td><td>{{ \Illuminate\Support\Str::limit($row->description ?: '-', 60) }}</td><td><span class="badge bg-light text-dark border">{{ $row->rooms_count }} kamar</span></td>
                <td class="text-center text-nowrap">
                    <a href="{{ route('admin.room-types.show', $row->id) }}" class="btn btn-icon btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.room-types.edit', $row->id) }}" class="btn btn-icon btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.room-types.destroy', $row->id) }}" class="d-inline js-confirm" data-message="Arsipkan data &quot;{{ $row->name }}&quot;? Data tidak akan tampil lagi di sistem.">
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
