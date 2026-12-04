@extends('layouts.admin')
@section('title', 'Detail Pengguna')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">{{ $row->name }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card"><div class="card-body text-center">
            <img src="{{ img_src($row->img_url) }}" class="avatar-lg mb-3" alt="">
            <h5 class="fw-semibold mb-1">{{ $row->name }}</h5>
            <span class="badge {{ $row->role === 'admin' ? 'bg-primary' : 'bg-info text-dark' }}">{{ ucfirst($row->role) }}</span>
            <dl class="detail-list text-start mt-4 mb-3">
                <dt>Email</dt><dd>{{ $row->email }}</dd>
                <dt>No. WhatsApp</dt><dd>{{ $row->phone }}</dd>
                <dt>Bergabung</dt><dd class="mb-0">{{ fdate($row->created_at) }}</dd>
            </dl>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.users.edit', $row) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Riwayat Booking (10 terbaru)</div>
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead><tr><th>Kode</th><th>Hotel &amp; Kamar</th><th>Check-in</th><th>Total</th><th>Status</th><th>Bayar</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td>{{ $b->booking_code }}</td>
                            <td>{{ $b->room->hotel->name }} - {{ $b->room->roomType->name }} ({{ $b->room->room_number }})</td>
                            <td>{{ fdate($b->check_in_date) }}</td>
                            <td>{{ rupiah($b->total_price) }}</td>
                            <td><span class="badge {{ badge_class($b->status) }}">{{ ucfirst($b->status) }}</span></td>
                            <td><span class="badge {{ badge_class($b->payment?->status ?? 'pending') }}">{{ $b->payment ? ucfirst($b->payment->status) : 'Belum bayar' }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-icon btn-outline-info"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-row">Pengguna ini belum memiliki booking.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
