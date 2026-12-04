@extends('layouts.admin')
@section('title', 'Dashboard Ringkasan')

@section('content')
<div class="page-head">
    <div>
        <h2>Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h2>
        <p>Ringkasan aktivitas hotel pada {{ fdate(now()) }}</p>
    </div>
    <div class="quick-actions d-flex flex-wrap gap-2">
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Booking Baru</a>
        <a href="{{ route('admin.hotels.create') }}" class="btn btn-outline-primary"><i class="bi bi-building-add"></i> Hotel</a>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-outline-primary"><i class="bi bi-door-open"></i> Kamar</a>
    </div>
</div>

{{-- Kartu statistik utama --}}
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body">
        <div class="stat-icon blue"><i class="bi bi-calendar-check"></i></div>
        <div><div class="stat-label">Total Bookings</div><div class="stat-value">{{ fnumber($stats['total_bookings']) }}</div></div>
    </div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body">
        <div class="stat-icon green"><i class="bi bi-door-open"></i></div>
        <div><div class="stat-label">Kamar Tersedia Hari Ini</div><div class="stat-value">{{ fnumber($stats['rooms_available']) }}</div></div>
    </div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body">
        <div class="stat-icon amber"><i class="bi bi-buildings"></i></div>
        <div><div class="stat-label">Total Hotels</div><div class="stat-value">{{ fnumber($stats['total_hotels']) }}</div></div>
    </div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body">
        <div class="stat-icon cyan"><i class="bi bi-cash-coin"></i></div>
        <div><div class="stat-label">Pendapatan (Paid)</div><div class="stat-value">{{ rupiah($stats['revenue']) }}</div></div>
    </div></div></div>
</div>

{{-- Statistik tambahan --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><a href="{{ route('admin.bookings.index') }}" class="text-decoration-none text-reset"><div class="card mini-stat"><i class="bi bi-hourglass-split"></i><div><div class="v">{{ fnumber($stats['pending_bookings']) }}</div><div class="l">Booking Pending</div></div></div></a></div>
    <div class="col-6 col-lg-3"><div class="card mini-stat"><i class="bi bi-box-arrow-in-right"></i><div><div class="v">{{ fnumber($stats['checkin_today']) }}</div><div class="l">Check-in Hari Ini</div></div></div></div>
    <div class="col-6 col-lg-3"><a href="{{ route('admin.users.index') }}" class="text-decoration-none text-reset"><div class="card mini-stat"><i class="bi bi-people"></i><div><div class="v">{{ fnumber($stats['customers']) }}</div><div class="l">Customer</div></div></div></a></div>
    <div class="col-6 col-lg-3"><div class="card mini-stat"><i class="bi bi-graph-up-arrow"></i><div><div class="v">{{ rupiah($stats['month_revenue']) }}</div><div class="l">Pendapatan Bulan Ini</div></div></div></div>
</div>

{{-- Chart --}}
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">Booking &amp; Pendapatan 6 Bulan Terakhir</div>
            <div class="card-body"><div class="chart-box"><canvas id="chartTrend"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">Status Booking</div>
            <div class="card-body">
                @if (array_sum($chart['status']->all()) > 0)
                    <div class="chart-box sm"><canvas id="chartStatus"></canvas></div>
                @else
                    <div class="empty-row">Belum ada data booking.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Data Pemesanan Terbaru</span>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-light">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead><tr><th>Kode</th><th>Customer</th><th>Hotel &amp; Kamar</th><th>Check-in</th><th>Total (Rp)</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($recentBookings as $r)
                        <tr>
                            <td class="fw-semibold">{{ $r->booking_code }}</td>
                            <td>{{ $r->customer }}</td>
                            <td>{{ $r->hotel }}<div class="small text-muted">{{ $r->room_type }} ({{ $r->room_number }})</div></td>
                            <td>{{ fdate($r->check_in_date) }}</td>
                            <td>{{ fnumber($r->total_price) }}</td>
                            <td>
                                <span class="badge {{ badge_class($r->status) }}">{{ ucfirst($r->status) }}</span>
                                <span class="badge {{ badge_class($r->payment_status ?? 'pending') }}">{{ $r->payment_status ? ucfirst($r->payment_status) : 'Belum bayar' }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('invoices.download', $r->id) }}" class="btn btn-icon btn-outline-danger" title="Invoice PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                                <a href="{{ wa_link($r->guest_phone, 'Halo '.$r->customer.', booking '.$r->booking_code.' di '.$r->hotel.' berstatus '.ucfirst($r->status).'.') }}" target="_blank" rel="noopener" class="btn btn-icon btn-outline-success" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                <a href="{{ route('admin.bookings.show', $r->id) }}" class="btn btn-icon btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-row">Belum ada booking.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header">Hotel Terlaris</div>
            <ul class="list-group list-group-flush">
                @forelse ($topHotels as $i => $h)
                    <li class="list-group-item d-flex align-items-center gap-3">
                        <span class="badge bg-primary rounded-pill">{{ $i + 1 }}</span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $h->name }}</div>
                            <div class="small text-muted">{{ $h->city }} - {{ $h->total_bookings }} booking</div>
                        </div>
                        <div class="small fw-semibold">{{ rupiah($h->total_value) }}</div>
                    </li>
                @empty
                    <li class="list-group-item empty-row">Belum ada data.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    (function () {
        var data = @json($chart);
        var rupiah = function (v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); };

        var trend = document.getElementById('chartTrend');
        if (trend && window.Chart) {
            new Chart(trend, {
                data: {
                    labels: data.labels,
                    datasets: [
                        { type: 'bar', label: 'Pendapatan (Rp)', data: data.revenue, backgroundColor: 'rgba(47,111,237,.25)', borderColor: '#2f6fed', borderWidth: 1, borderRadius: 6, yAxisID: 'yRev', order: 2 },
                        { type: 'line', label: 'Jumlah Booking', data: data.bookings, borderColor: '#f59e0b', backgroundColor: '#f59e0b', tension: .35, pointRadius: 4, yAxisID: 'yBook', order: 1 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': ' + (c.dataset.yAxisID === 'yRev' ? rupiah(c.parsed.y) : c.parsed.y); } } } },
                    scales: {
                        yRev: { position: 'left', beginAtZero: true, ticks: { callback: function (v) { return v >= 1000000 ? (v / 1000000) + ' jt' : v >= 1000 ? (v / 1000) + ' rb' : v; } } },
                        yBook: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, ticks: { precision: 0 } }
                    }
                }
            });
        }

        var status = document.getElementById('chartStatus');
        if (status && window.Chart) {
            new Chart(status, {
                type: 'doughnut',
                data: { labels: data.status_labels, datasets: [{ data: data.status, backgroundColor: ['#ffc107', '#198754', '#dc3545', '#6c757d'], borderWidth: 0 }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' } } }
            });
        }
    })();
</script>
@endpush
