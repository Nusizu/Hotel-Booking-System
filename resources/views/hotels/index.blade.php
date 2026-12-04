@extends('layouts.admin')
@section('title', 'Data Hotels')
@section('content')
<div class="page-head">
    <div><h2>Data Hotels</h2><p>Kelola data hotel dan penginapan</p></div>
    <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Hotel</a>
</div>
<div class="card"><div class="card-body">
    
    <div class="table-responsive">
    <table id="tbl-hotels" class="table table-modern align-middle datatable w-100">
        <thead><tr><th>No</th><th>Gambar</th><th>Nama</th><th>Kota</th><th>Bintang</th><th>Kamar</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        @foreach ($hotels as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><img src="{{ img_src($row->img_url) }}" class="thumb" alt=""></td><td><div class="fw-semibold">{{ $row->name }}</div><div class="small text-muted">{{ $row->phone ?: '-' }}</div></td><td>{{ $row->city }}</td><td data-order="{{ $row->star_rating }}"><span class="text-warning">{!! str_repeat('<i class="bi bi-star-fill"></i>', $row->star_rating) !!}</span></td><td><span class="badge bg-light text-dark border">{{ $row->rooms_count }} kamar</span></td>
                <td class="text-center text-nowrap">
                    <a href="{{ route('admin.hotels.show', $row->slug) }}" class="btn btn-icon btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.hotels.edit', $row->slug) }}" class="btn btn-icon btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.hotels.destroy', $row->slug) }}" class="d-inline js-confirm" data-message="Arsipkan data &quot;{{ $row->name }}&quot;? Data tidak akan tampil lagi di sistem.">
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
