@extends('layouts.admin')
@section('title', 'Data Bookings')
@section('content')
<div class="page-head">
    <div><h2>Data Bookings</h2><p>Kelola data pemesanan kamar</p></div>
    <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Booking</a>
</div>
<div class="card"><div class="card-body">
    <div class="dt-toolbar">
        <select class="form-select form-select-sm js-dt-filter" data-table="#tbl-bookings" data-col="6">
            <option value="">Status booking: Semua</option>
            @foreach (\App\Models\Booking::STATUSES as $s)<option value="{{ ucfirst($s) }}">{{ ucfirst($s) }}</option>@endforeach
        </select>
        <select class="form-select form-select-sm js-dt-filter" data-table="#tbl-bookings" data-col="7">
            <option value="">Pembayaran: Semua</option>
            <option value="Paid">Paid</option><option value="Pending">Pending</option>
            <option value="Failed">Failed</option><option value="Belum bayar">Belum bayar</option>
        </select>
    </div>
    <div class="table-responsive">
    <table id="tbl-bookings" class="table table-modern align-middle datatable w-100">
        <thead><tr><th>Kode</th><th>Customer</th><th>Hotel &amp; Kamar</th><th>Check-in</th><th>Check-out</th><th>Total (Rp)</th><th>Status</th><th>Pembayaran</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        @foreach ($bookings as $b)
            <tr>
                <td class="fw-semibold">{{ $b->booking_code }}</td>
                <td>{{ $b->customer }}</td>
                <td>{{ $b->hotel }}<div class="small text-muted">{{ $b->room_type }} ({{ $b->room_number }})</div></td>
                <td data-order="{{ \Carbon\Carbon::parse($b->check_in_date)->format('Ymd') }}">{{ fdate($b->check_in_date) }}</td>
                <td data-order="{{ \Carbon\Carbon::parse($b->check_out_date)->format('Ymd') }}">{{ fdate($b->check_out_date) }}</td>
                <td data-order="{{ $b->total_price }}">{{ fnumber($b->total_price) }}</td>
                <td><span class="badge {{ badge_class($b->status) }}">{{ ucfirst($b->status) }}</span></td>
                <td><span class="badge {{ badge_class($b->payment_status ?? 'pending') }}">{{ $b->payment_status ? ucfirst($b->payment_status) : 'Belum bayar' }}</span></td>
                <td class="text-center text-nowrap">
                    <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn btn-icon btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.bookings.edit', $b->id) }}" class="btn btn-icon btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    <a href="{{ route('invoices.download', $b->id) }}" class="btn btn-icon btn-outline-danger" title="Invoice PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                    <form method="POST" action="{{ route('admin.bookings.destroy', $b->id) }}" class="d-inline js-confirm" data-message="Arsipkan booking {{ $b->booking_code }}?">
                        @csrf @method('DELETE')
                        <button class="btn btn-icon btn-outline-dark" title="Arsipkan"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div></div>
@endsection
