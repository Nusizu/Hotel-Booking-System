@extends('layouts.admin')
@section('title', 'Data Rooms')
@section('content')
<div class="page-head">
    <div><h2>Data Rooms</h2><p>Kelola kamar, harga, dan status operasional</p></div>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kamar</a>
</div>
<div class="card"><div class="card-body">
    <div class="dt-toolbar"><select class="form-select form-select-sm js-dt-filter" data-table="#tbl-rooms" data-col="6"><option value="">Status: Semua</option><option value="Available">Available</option><option value="Maintenance">Maintenance</option></select></div>
    <div class="table-responsive">
    <table id="tbl-rooms" class="table table-modern align-middle datatable w-100">
        <thead><tr><th>No</th><th>Gambar</th><th>Hotel</th><th>No. Kamar</th><th>Tipe</th><th>Harga / Malam</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        @foreach ($rooms as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><img src="{{ img_src($row->img_url) }}" class="thumb" alt=""></td><td>{{ $row->hotel_name }}</td><td><span class="fw-semibold">{{ $row->room_number }}</span></td><td>{{ $row->type_name }}</td><td data-order="{{ $row->price_per_night }}">{{ rupiah($row->price_per_night) }}</td><td><span class="badge {{ badge_class($row->status) }}">{{ ucfirst($row->status) }}</span></td>
                <td class="text-center text-nowrap">
                    <a href="{{ route('admin.rooms.show', $row->slug) }}" class="btn btn-icon btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.rooms.edit', $row->slug) }}" class="btn btn-icon btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.rooms.destroy', $row->slug) }}" class="d-inline js-confirm" data-message="Arsipkan data &quot;{{ 'Kamar '.$row->room_number }}&quot;? Data tidak akan tampil lagi di sistem.">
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
