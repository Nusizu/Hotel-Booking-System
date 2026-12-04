{{-- Form pencarian hotel (hero & halaman daftar). Variabel opsional: $compact --}}
<form method="GET" action="{{ route('hotels.index') }}" class="row g-2 align-items-end" data-date-range>
    <div class="col-lg-4 col-md-12">
        <label class="form-label">Hotel atau Kota</label>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Contoh: Jakarta atau Hotel Mulia">
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <label class="form-label">Check-in</label>
        <input type="date" name="check_in" data-role="in" value="{{ request('check_in') }}" min="{{ now()->toDateString() }}" class="form-control">
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <label class="form-label">Check-out</label>
        <input type="date" name="check_out" data-role="out" value="{{ request('check_out') }}" min="{{ now()->addDay()->toDateString() }}" class="form-control">
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <label class="form-label">Tamu</label>
        <select name="guests" class="form-select">
            <option value="">Semua</option>
            @foreach ([1, 2, 3, 4, 5, 6] as $g)
                <option value="{{ $g }}" @selected(request('guests') == $g)>{{ $g }} tamu</option>
            @endforeach
        </select>
    </div>
    <div class="col-lg-2 col-md-4 col-6 d-grid">
        <button class="btn btn-accent"><i class="bi bi-search"></i> Cari</button>
    </div>
</form>
