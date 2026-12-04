<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\Booking;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    private function rules(Request $request, ?Room $room = null): array
    {
        return [
            'hotel_id' => 'required|exists:tbl_hotels,id',
            'room_type_id' => 'required|exists:tbl_room_types,id',
            'room_number' => ['required', 'max:20',
                Rule::unique('tbl_rooms')->where('hotel_id', $request->hotel_id)->ignore($room?->id)],
            'price_per_night' => 'required|integer|min:0',
            'capacity' => 'required|integer|min:1',
            'facilities' => 'nullable',
            'status' => 'required|in:available,maintenance',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function formData(): array
    {
        return [
            'hotels' => Hotel::active()->orderBy('name')->get(),
            'roomTypes' => RoomType::active()->orderBy('name')->get(),
        ];
    }

    private function makeSlug(array $data, ?int $ignoreId = null): string
    {
        $hotel = Hotel::find($data['hotel_id']);
        $type = RoomType::find($data['room_type_id']);

        return make_slug('tbl_rooms', "{$hotel->name} {$type->name} {$data['room_number']}", $ignoreId);
    }

    public function index()
    {
        // JOIN: rooms + hotels + room types
        $rooms = DB::table('tbl_rooms as r')
            ->join('tbl_hotels as h', 'h.id', '=', 'r.hotel_id')
            ->join('tbl_room_types as t', 't.id', '=', 'r.room_type_id')
            ->where('r.archived', 0)->where('h.archived', 0)
            ->select('r.*', 'h.name as hotel_name', 't.name as type_name')
            ->orderByDesc('r.id')->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));
        $data['slug'] = $this->makeSlug($data);
        if ($request->hasFile('image')) {
            $data['img_url'] = upload_image($request->file('image'), 'rooms');
        }
        unset($data['image']);

        Room::create($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Room $room)
    {
        abort_if($room->archived, 404);
        $room->load(['hotel', 'roomType']);
        $bookings = Booking::active()->where('room_id', $room->id)->with(['user', 'payment'])->latest('id')->take(10)->get();

        return view('rooms.show', ['row' => $room, 'bookings' => $bookings]);
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', ['row' => $room] + $this->formData());
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate($this->rules($request, $room));
        $data['slug'] = $this->makeSlug($data, $room->id);
        if ($request->hasFile('image')) {
            delete_image($room->img_url);
            $data['img_url'] = upload_image($request->file('image'), 'rooms');
        }
        unset($data['image']);

        $room->update($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $room->archive();

        return back()->with('success', 'Kamar berhasil diarsipkan.');
    }
}
