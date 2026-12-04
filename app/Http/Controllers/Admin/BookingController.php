<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    private function rules(): array
    {
        return [
            'user_id' => 'required|exists:tbl_users,id',
            'room_id' => 'required|exists:tbl_rooms,id',
            'guest_name' => 'required|max:100',
            'guest_phone' => 'required|max:20',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'notes' => 'nullable',
            'status' => 'required|in:'.implode(',', Booking::STATUSES),
        ];
    }

    private function formData(): array
    {
        return [
            'users' => User::active()->where('role', 'customer')->orderBy('name')->get(),
            'rooms' => Room::active()->with(['hotel', 'roomType'])
                ->whereHas('hotel', fn ($q) => $q->active())->get()
                ->sortBy(fn ($r) => $r->hotel->name.$r->room_number),
        ];
    }

    /** Hitung malam & total, cek ketersediaan. Mengembalikan null jika bentrok. */
    private function prepare(array $data, ?int $ignoreId = null): ?array
    {
        $room = Room::findOrFail($data['room_id']);

        // Booking yang dibatalkan tidak perlu cek bentrok
        if ($data['status'] !== 'cancelled'
            && ! Booking::isAvailable($room->id, $data['check_in_date'], $data['check_out_date'], $ignoreId)) {
            return null;
        }

        [$nights, $total] = Booking::calculate($room, $data['check_in_date'], $data['check_out_date']);

        return $data + ['total_nights' => $nights, 'total_price' => $total];
    }

    public function index()
    {
        // JOIN: bookings + users + rooms + hotels + room types + payments
        $bookings = DB::table('tbl_bookings as b')
            ->join('tbl_users as u', 'u.id', '=', 'b.user_id')
            ->join('tbl_rooms as r', 'r.id', '=', 'b.room_id')
            ->join('tbl_hotels as h', 'h.id', '=', 'r.hotel_id')
            ->join('tbl_room_types as t', 't.id', '=', 'r.room_type_id')
            ->leftJoin('tbl_payments as p', 'p.booking_id', '=', 'b.id')
            ->where('b.archived', 0)
            ->select('b.id', 'b.booking_code', 'b.guest_name', 'b.check_in_date', 'b.check_out_date',
                'b.total_price', 'b.status', 'u.name as customer', 'h.name as hotel',
                't.name as room_type', 'r.room_number', 'p.status as payment_status')
            ->orderByDesc('b.id')->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('bookings.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->prepare($request->validate($this->rules()));
        if (! $data) {
            return back()->withInput()->withErrors(['room_id' => 'Kamar sudah dipesan pada tanggal tersebut.']);
        }

        Booking::create($data);

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil ditambahkan.');
    }

    public function show(Booking $booking)
    {
        abort_if($booking->archived, 404);
        $booking->load(['user', 'room.hotel', 'room.roomType', 'payment']);

        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        abort_if($booking->archived, 404);

        return view('bookings.edit', ['row' => $booking] + $this->formData());
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $this->prepare($request->validate($this->rules()), $booking->id);
        if (! $data) {
            return back()->withInput()->withErrors(['room_id' => 'Kamar sudah dipesan pada tanggal tersebut.']);
        }

        $booking->update($data);

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $booking->archive();

        return back()->with('success', 'Booking berhasil diarsipkan.');
    }
}
