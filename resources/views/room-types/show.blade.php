@extends('layouts.admin')
@section('title', 'Detail Tipe Kamar')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.room-types.index') }}">Data Room Types</a></li>
    <li class="breadcrumb-item active">{{ $row->name }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h5 class="fw-semibold">{{ $row->name }}</h5>
            <dl class="detail-list mb-3">
                <dt>Kapasitas</dt><dd>{{ $row->capacity }} tamu</dd>
                <dt>Deskripsi</dt><dd>{{ $row->description ?: '-' }}</dd>
                <dt>Jumlah Kamar</dt><dd class="mb-0">{{ $rooms->count() }} kamar</dd>
            </dl>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.room-types.edit', $row) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
                <a href="{{ route('admin.room-types.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Kamar dengan Tipe Ini</div>
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead><tr><th>Hotel</th><th>No. Kamar</th><th>Harga / Malam</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td>{{ $room->hotel->name }}</td>
                            <td class="fw-semibold">{{ $room->room_number }}</td>
                            <td>{{ rupiah($room->price_per_night) }}</td>
                            <td><span class="badge {{ badge_class($room->status) }}">{{ ucfirst($room->status) }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.rooms.show', $room) }}" class="btn btn-icon btn-outline-info"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-row">Belum ada kamar bertipe ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
