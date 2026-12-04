@php
    $keep = array_filter(request()->only(['check_in', 'check_out', 'guests']));
    $url = route('hotels.show', ['hotel' => $hotel->slug] + $keep);
@endphp
<div class="card hotel-card h-100">
    <a href="{{ $url }}" class="hotel-card__img">
        <img src="{{ img_src($hotel->img_url) }}" alt="{{ $hotel->name }}" loading="lazy">
        <span class="hotel-card__star"><i class="bi bi-star-fill"></i> {{ $hotel->star_rating }}</span>
    </a>
    <div class="card-body pb-2">
        <div class="hotel-card__city"><i class="bi bi-geo-alt-fill"></i> {{ $hotel->city }}</div>
        <h3 class="hotel-card__title"><a href="{{ $url }}">{{ $hotel->name }}</a></h3>
        <p class="hotel-card__desc">{{ \Illuminate\Support\Str::limit($hotel->description ?: 'Hotel nyaman dengan pelayanan terbaik.', 85) }}</p>
    </div>
    <div class="card-footer">
        <div>
            @if ($hotel->min_price)
                <div class="price-from">Mulai dari</div>
                <div class="price-value">{{ rupiah($hotel->min_price) }}</div>
            @else
                <div class="price-from">Kamar belum tersedia</div>
            @endif
        </div>
        <a href="{{ $url }}" class="btn btn-sm btn-primary">Lihat Kamar</a>
    </div>
</div>
