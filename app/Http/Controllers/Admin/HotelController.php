<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|max:100',
            'city' => 'required|max:60',
            'address' => 'required',
            'phone' => 'nullable|max:20',
            'star_rating' => 'required|integer|between:1,5',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $hotels = Hotel::active()->withCount(['rooms' => fn ($q) => $q->active()])->latest('id')->get();

        return view('hotels.index', compact('hotels'));
    }

    public function create()
    {
        return view('hotels.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['slug'] = make_slug('tbl_hotels', $data['name']);
        if ($request->hasFile('image')) {
            $data['img_url'] = upload_image($request->file('image'), 'hotels');
        }
        unset($data['image']);

        Hotel::create($data);

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel berhasil ditambahkan.');
    }

    public function show(Hotel $hotel)
    {
        abort_if($hotel->archived, 404);

        $rooms = $hotel->rooms()->active()->with('roomType')->orderBy('room_number')->get();
        $bookingsCount = Booking::active()->whereHas('room', fn ($q) => $q->where('hotel_id', $hotel->id))->count();
        $revenue = (int) DB::table('tbl_payments as p')
            ->join('tbl_bookings as b', 'b.id', '=', 'p.booking_id')
            ->join('tbl_rooms as r', 'r.id', '=', 'b.room_id')
            ->where('r.hotel_id', $hotel->id)->where('p.status', 'paid')->where('p.archived', 0)
            ->sum('p.amount');

        return view('hotels.show', compact('hotel', 'rooms', 'bookingsCount', 'revenue'));
    }

    public function edit(Hotel $hotel)
    {
        return view('hotels.edit', ['row' => $hotel]);
    }

    public function update(Request $request, Hotel $hotel)
    {
        $data = $request->validate($this->rules());
        $data['slug'] = make_slug('tbl_hotels', $data['name'], $hotel->id);
        if ($request->hasFile('image')) {
            delete_image($hotel->img_url);
            $data['img_url'] = upload_image($request->file('image'), 'hotels');
        }
        unset($data['image']);

        $hotel->update($data);

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel berhasil diperbarui.');
    }

    public function destroy(Hotel $hotel)
    {
        $hotel->rooms()->update(['archived' => 1]);
        $hotel->archive();

        return back()->with('success', 'Hotel dan kamarnya berhasil diarsipkan.');
    }
}
