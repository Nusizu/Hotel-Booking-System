<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'name' => 'required|max:60|unique:tbl_room_types,name'.($id ? ','.$id : ''),
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable',
        ];
    }

    public function index()
    {
        $roomTypes = RoomType::active()->withCount(['rooms' => fn ($q) => $q->active()])->latest('id')->get();

        return view('room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('room-types.create');
    }

    public function store(Request $request)
    {
        RoomType::create($request->validate($this->rules()));

        return redirect()->route('admin.room-types.index')->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function show(RoomType $room_type)
    {
        abort_if($room_type->archived, 404);
        $rooms = $room_type->rooms()->active()->with('hotel')->orderBy('hotel_id')->orderBy('room_number')->get();

        return view('room-types.show', ['row' => $room_type, 'rooms' => $rooms]);
    }

    public function edit(RoomType $room_type)
    {
        return view('room-types.edit', ['row' => $room_type]);
    }

    public function update(Request $request, RoomType $room_type)
    {
        $room_type->update($request->validate($this->rules($room_type->id)));

        return redirect()->route('admin.room-types.index')->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(RoomType $room_type)
    {
        if ($room_type->rooms()->active()->exists()) {
            return back()->with('error', 'Tipe kamar masih dipakai oleh kamar aktif, tidak bisa diarsipkan.');
        }
        $room_type->archive();

        return back()->with('success', 'Tipe kamar berhasil diarsipkan.');
    }
}
