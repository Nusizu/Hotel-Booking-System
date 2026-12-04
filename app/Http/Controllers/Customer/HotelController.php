<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\RoomType;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    private function parseDate(?string $value): ?string
    {
        try {
            return $value ? Carbon::parse($value)->toDateString() : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** Buang parameter query yang bukan teks/angka (mis. ?q[]=a) agar tidak menyebabkan error 500 */
    private function sanitizeQuery(Request $request): void
    {
        $request->query->replace(
            collect($request->query())->map(fn ($v) => is_scalar($v) ? $v : null)->all()
        );
    }

    /** Tanggal check-in/out yang valid dari query string (atau null) */
    private function dates(Request $request): array
    {
        $in = $this->parseDate($request->query('check_in'));
        $out = $this->parseDate($request->query('check_out'));

        return ($in && $out && $out > $in) ? [$in, $out] : [null, null];
    }

    /** Syarat kamar yang dipakai pada filter (harga, tipe, tamu, tanggal) */
    private function roomScope(Request $request): Closure
    {
        [$in, $out] = $this->dates($request);

        return function ($q) use ($request, $in, $out) {
            $q->active()->where('status', 'available')
                ->when($request->room_type_id, fn ($x, $v) => $x->where('room_type_id', (int) $v))
                ->when($request->min_price, fn ($x, $v) => $x->where('price_per_night', '>=', (int) $v))
                ->when($request->max_price, fn ($x, $v) => $x->where('price_per_night', '<=', (int) $v))
                ->when($request->guests, fn ($x, $v) => $x->where('capacity', '>=', (int) $v));

            if ($in && $out) {
                $q->whereDoesntHave('bookings', fn ($b) => $b->active()
                    ->whereIn('status', ['pending', 'confirmed', 'completed'])
                    ->whereDate('check_in_date', '<', $out)
                    ->whereDate('check_out_date', '>', $in));
            }
        };
    }

    private function hasRoomFilter(Request $request): bool
    {
        return $request->filled('room_type_id') || $request->filled('min_price')
            || $request->filled('max_price') || $request->filled('guests')
            || (bool) array_filter($this->dates($request));
    }

    /** Daftar hotel + pencarian dan filter */
    public function index(Request $request)
    {
        $this->sanitizeQuery($request);
        $roomScope = $this->roomScope($request);

        $query = Hotel::active()
            ->withMin(['rooms as min_price' => $roomScope], 'price_per_night')
            ->when($this->hasRoomFilter($request), fn ($q) => $q->whereHas('rooms', $roomScope))
            ->when($request->q, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('city', 'like', "%{$term}%")))
            ->when($request->city, fn ($q, $city) => $q->where('city', $city))
            ->when($request->star, fn ($q, $star) => $q->where('star_rating', '>=', (int) $star));

        match ($request->sort) {
            'price_asc' => $query->orderByRaw('min_price is null')->orderBy('min_price'),
            'price_desc' => $query->orderByRaw('min_price is null')->orderByDesc('min_price'),
            'newest' => $query->orderByDesc('id'),
            default => $query->orderByDesc('star_rating')->orderByDesc('id'),
        };

        $hotels = $query->paginate(9)->withQueryString();

        $cities = Hotel::active()->select('city')->distinct()->orderBy('city')->pluck('city');
        $roomTypes = RoomType::active()->orderBy('name')->get();

        // Daftar filter aktif untuk ditampilkan sebagai chip
        $activeFilters = collect([
            'q' => $request->q ? 'Cari: '.$request->q : null,
            'city' => $request->city ? 'Kota: '.$request->city : null,
            'star' => $request->star ? 'Bintang '.(int) $request->star.'+' : null,
            'room_type_id' => $request->room_type_id ? 'Tipe: '.($roomTypes->firstWhere('id', (int) $request->room_type_id)->name ?? '-') : null,
            'guests' => $request->guests ? (int) $request->guests.' tamu' : null,
            'min_price' => $request->min_price ? 'Min '.rupiah($request->min_price) : null,
            'max_price' => $request->max_price ? 'Maks '.rupiah($request->max_price) : null,
        ])->filter();
        [$in, $out] = $this->dates($request);
        if ($in && $out) {
            $activeFilters->put('dates', fdate($in).' - '.fdate($out));
        }

        return view('customer.hotels.index', compact('hotels', 'cities', 'roomTypes', 'activeFilters'));
    }

    /** Detail hotel + daftar kamar (ketersediaan dicek jika tanggal diisi) */
    public function show(Request $request, Hotel $hotel)
    {
        abort_if($hotel->archived, 404);
        $this->sanitizeQuery($request);

        [$in, $out] = $this->dates($request);

        $rooms = $hotel->rooms()->active()->with('roomType')->orderBy('price_per_night')->get();
        foreach ($rooms as $room) {
            $room->is_free = $room->status === 'available'
                && (! ($in && $out) || Booking::isAvailable($room->id, $in, $out));
        }

        $roomTypes = $rooms->pluck('roomType')->unique('id')->values();

        return view('customer.hotels.show', compact('hotel', 'rooms', 'roomTypes', 'in', 'out'));
    }
}
