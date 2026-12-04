@extends('layouts.admin')
@section('title', 'Payments')
@section('content')
<div class="page-head">
    <div><h2>Data Payments</h2><p>Kelola data pembayaran booking</p></div>
    <a href="{{ route('admin.payments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pembayaran</a>
</div>
<div class="card"><div class="card-body">
    <div class="dt-toolbar">
        <select class="form-select form-select-sm js-dt-filter" data-table="#tbl-payments" data-col="6">
            <option value="">Status: Semua</option>
            <option value="Paid">Paid</option><option value="Pending">Pending</option><option value="Failed">Failed</option>
        </select>
    </div>
    <div class="table-responsive">
    <table id="tbl-payments" class="table table-modern align-middle datatable w-100">
        <thead><tr><th>Invoice</th><th>Kode Booking</th><th>Customer</th><th>Hotel</th><th>Metode</th><th>Jumlah (Rp)</th><th>Status</th><th>Dibayar</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        @foreach ($payments as $p)
            <tr>
                <td class="fw-semibold">{{ $p->invoice_number }}</td>
                <td>{{ $p->booking_code }}</td>
                <td>{{ $p->customer }}</td>
                <td>{{ $p->hotel }}</td>
                <td>{{ \App\Models\Payment::METHODS[$p->payment_method] }}</td>
                <td data-order="{{ $p->amount }}">{{ fnumber($p->amount) }}</td>
                <td><span class="badge {{ badge_class($p->status) }}">{{ ucfirst($p->status) }}</span></td>
                <td data-order="{{ $p->paid_at ? \Carbon\Carbon::parse($p->paid_at)->format('YmdHis') : 0 }}">{{ $p->paid_at ? fdate($p->paid_at) : '-' }}</td>
                <td class="text-center text-nowrap">
                    <a href="{{ route('admin.payments.show', $p->id) }}" class="btn btn-icon btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.payments.edit', $p->id) }}" class="btn btn-icon btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.payments.destroy', $p->id) }}" class="d-inline js-confirm" data-message="Arsipkan pembayaran {{ $p->invoice_number }}?">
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
