@extends('layouts.customer')
@section('title', 'Booking Kamar')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('hotels.show', $room->hotel) }}">{{ $room->hotel->name }}</a></li>
    <li class="breadcrumb-item active">Booking</li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card"><div class="card-body p-4">
            <h1 class="h5 fw-semibold mb-3">Data Pemesanan</h1>
            <form method="POST" action="{{ route('bookings.store', $room) }}" class="js-once" data-date-range>
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Tamu <span class="text-danger">*</span></label>
                        <input type="text" name="guest_name" value="{{ old('guest_name', auth()->user()->name) }}" class="form-control @error('guest_name') is-invalid @enderror" placeholder="Nama tamu" required autofocus>
                        @error('guest_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="guest_phone" value="{{ old('guest_phone', auth()->user()->phone) }}" class="form-control @error('guest_phone') is-invalid @enderror" placeholder="08123456789" required>
                        @error('guest_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Check-in <span class="text-danger">*</span></label>
                        <input type="date" id="check_in" name="check_in_date" data-role="in" value="{{ old('check_in_date', request('check_in')) }}" min="{{ now()->toDateString() }}" class="form-control @error('check_in_date') is-invalid @enderror" required>
                        @error('check_in_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Check-out <span class="text-danger">*</span></label>
                        <input type="date" id="check_out" name="check_out_date" data-role="out" value="{{ old('check_out_date', request('check_out')) }}" min="{{ now()->addDay()->toDateString() }}" class="form-control @error('check_out_date') is-invalid @enderror" required>
                        @error('check_out_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div id="availability" class="mb-3"></div>
                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" rows="2" class="form-control" placeholder="Permintaan khusus (opsional)">{{ old('notes') }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('hotels.show', $room->hotel) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Booking Sekarang</button>
                </div>
            </form>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h2 class="h6 fw-semibold mb-3">Ringkasan Kamar</h2>
            <img src="{{ img_src($room->img_url) }}" class="img-fluid rounded mb-3 w-100" style="height:170px;object-fit:cover" alt="">
            <div class="fw-semibold">{{ $room->hotel->name }}</div>
            <div class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> {{ $room->hotel->city }}</div>
            <div class="small">{{ $room->roomType->name }} - Kamar {{ $room->room_number }} - Maks. {{ $room->capacity }} tamu</div>
            <div class="total-box mt-3 d-flex justify-content-between align-items-center">
                <span class="small text-muted">Harga per malam</span>
                <span class="price-value">{{ rupiah($room->price_per_night) }}</span>
            </div>
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // AJAX: cek ketersediaan & total harga tanpa reload halaman
    (function () {
        var cin = document.getElementById('check_in');
        var cout = document.getElementById('check_out');
        var box = document.getElementById('availability');
        var endpoint = @json(route('bookings.availability', $room));

        function check() {
            if (!cin.value || !cout.value || cout.value <= cin.value) { box.innerHTML = ''; return; }
            var url = new URL(endpoint);
            url.searchParams.set('check_in_date', cin.value);
            url.searchParams.set('check_out_date', cout.value);
            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (d) {
                    if (!d) { box.innerHTML = ''; return; }
                    box.innerHTML = d.available
                        ? '<div class="alert alert-success py-2 mb-0"><i class="bi bi-check-circle"></i> Kamar tersedia. ' + d.nights + ' malam, total <strong>' + d.total_label + '</strong></div>'
                        : '<div class="alert alert-danger py-2 mb-0"><i class="bi bi-x-circle"></i> Kamar tidak tersedia pada tanggal tersebut.</div>';
                })
                .catch(function () { box.innerHTML = ''; });
        }
        cin.addEventListener('change', check);
        cout.addEventListener('change', check);
        check();
    })();
</script>
@endpush
