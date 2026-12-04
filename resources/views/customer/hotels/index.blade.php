@extends('layouts.customer')
@section('title', 'Cari Hotel')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item active">Hotel</li>
@endsection

@section('content')
<div class="row g-4">
    {{-- Sidebar filter --}}
    <div class="col-lg-3">
        <button class="btn btn-outline-brand w-100 d-lg-none mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterBox">
            <i class="bi bi-funnel"></i> Filter &amp; Pencarian
        </button>
        <div class="collapse d-lg-block" id="filterBox">
            <form id="filter-form" method="GET" action="{{ route('hotels.index') }}" class="card filter-card" data-date-range>
                <div class="card-body">
                    <h6 class="fw-semibold mb-3"><i class="bi bi-funnel"></i> Filter</h6>
                    <div class="mb-3">
                        <label class="form-label">Nama hotel / kota</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kota</label>
                        <select name="city" class="form-select">
                            <option value="">Semua kota</option>
                            @foreach ($cities as $c)
                                <option value="{{ $c }}" @selected(request('city') == $c)>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Check-in</label>
                            <input type="date" name="check_in" data-role="in" value="{{ request('check_in') }}" min="{{ now()->toDateString() }}" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Check-out</label>
                            <input type="date" name="check_out" data-role="out" value="{{ request('check_out') }}" min="{{ now()->addDay()->toDateString() }}" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bintang minimal</label>
                        <select name="star" class="form-select">
                            <option value="">Semua</option>
                            @foreach ([5, 4, 3, 2, 1] as $s)
                                <option value="{{ $s }}" @selected(request('star') == $s)>{{ $s }} ke atas</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe kamar</label>
                        <select name="room_type_id" class="form-select">
                            <option value="">Semua tipe</option>
                            @foreach ($roomTypes as $t)
                                <option value="{{ $t->id }}" @selected(request('room_type_id') == $t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah tamu</label>
                        <select name="guests" class="form-select">
                            <option value="">Semua</option>
                            @foreach ([1, 2, 3, 4, 5, 6] as $g)
                                <option value="{{ $g }}" @selected(request('guests') == $g)>{{ $g }} tamu</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga per malam (Rp)</label>
                        <div class="row g-2">
                            <div class="col-6"><input type="number" name="min_price" value="{{ request('min_price') }}" min="0" step="10000" class="form-control" placeholder="Min"></div>
                            <div class="col-6"><input type="number" name="max_price" value="{{ request('max_price') }}" min="0" step="10000" class="form-control" placeholder="Maks"></div>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary"><i class="bi bi-search"></i> Terapkan</button>
                        <a href="{{ route('hotels.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Hasil --}}
    <div class="col-lg-9">
        <div class="result-bar">
            <div>
                <h1 class="h5 fw-semibold mb-0">{{ fnumber($hotels->total()) }} hotel ditemukan</h1>
                <div class="mt-1">
                    @foreach ($activeFilters as $label)
                        <span class="active-filter">{{ $label }}</span>
                    @endforeach
                </div>
            </div>
            <select name="sort" form="filter-form" class="form-select w-auto" data-autosubmit>
                <option value="">Rekomendasi</option>
                <option value="price_asc" @selected(request('sort') == 'price_asc')>Harga terendah</option>
                <option value="price_desc" @selected(request('sort') == 'price_desc')>Harga tertinggi</option>
                <option value="newest" @selected(request('sort') == 'newest')>Terbaru</option>
            </select>
        </div>

        <div class="row g-3">
            @forelse ($hotels as $hotel)
                <div class="col-md-6 col-xl-4">@include('partials.hotel-card', ['hotel' => $hotel])</div>
            @empty
                <div class="col-12">
                    <div class="card"><div class="card-body empty-state">
                        <i class="bi bi-search"></i>
                        <h6 class="mt-2 fw-semibold">Hotel tidak ditemukan</h6>
                        <p class="text-muted small">Coba ubah kata kunci, tanggal, atau kurangi filter.</p>
                        <a href="{{ route('hotels.index') }}" class="btn btn-primary btn-sm">Reset Filter</a>
                    </div></div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $hotels->links() }}</div>
    </div>
</div>
@endsection
