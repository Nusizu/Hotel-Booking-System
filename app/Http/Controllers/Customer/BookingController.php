<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private function authorizeBooking(Booking $booking): void
    {
        abort_if($booking->archived, 404);
        abort_unless($booking->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
    }

    private function authorizeRoom(Room $room): Room
    {
        $room->loadMissing(['hotel', 'roomType']);
        abort_if($room->archived || $room->hotel->archived, 404);

        return $room;
    }

    /** Riwayat booking milik user yang login, dengan filter status */
    public function index(Request $request)
    {
        $base = Booking::active()->where('user_id', auth()->id());

        $counts = (clone $base)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $status = in_array($request->status, Booking::STATUSES, true) ? $request->status : null;

        $bookings = (clone $base)
            ->when($status, fn ($q, $s) => $q->where('status', $s))
            ->with(['room.hotel', 'room.roomType', 'payment'])
            ->latest('id')->paginate(8)->withQueryString();

        return view('customer.bookings.index', compact('bookings', 'counts', 'status'));
    }

    public function create(Room $room)
    {
        $room = $this->authorizeRoom($room);

        return view('customer.bookings.create', compact('room'));
    }

    public function store(Request $request, Room $room)
    {
        $room = $this->authorizeRoom($room);

        if ($room->status !== 'available') {
            return back()->with('error', 'Kamar sedang tidak tersedia (maintenance).');
        }

        $data = $request->validate([
            'guest_name' => 'required|max:100',
            'guest_phone' => 'required|max:20',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'notes' => 'nullable|max:500',
        ]);

        if (! Booking::isAvailable($room->id, $data['check_in_date'], $data['check_out_date'])) {
            return back()->withInput()->withErrors(['check_in_date' => 'Kamar sudah dipesan pada tanggal tersebut. Pilih tanggal lain.']);
        }

        [$nights, $total] = Booking::calculate($room, $data['check_in_date'], $data['check_out_date']);

        $booking = Booking::create($data + [
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'total_nights' => $nights,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        return redirect()->route('payments.create', $booking)
            ->with('success', 'Booking berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function show(Booking $booking)
    {
        $this->authorizeBooking($booking);
        $booking->load(['room.hotel', 'room.roomType', 'payment']);

        return view('customer.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        $this->authorizeBooking($booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking berstatus Pending yang bisa dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    /** AJAX: cek ketersediaan & total harga */
    public function availability(Request $request, Room $room)
    {
        $request->validate([
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        $available = $room->status === 'available'
            && Booking::isAvailable($room->id, $request->check_in_date, $request->check_out_date);
        [$nights, $total] = Booking::calculate($room, $request->check_in_date, $request->check_out_date);

        return response()->json([
            'available' => $available,
            'nights' => $nights,
            'total' => $total,
            'total_label' => rupiah($total),
        ]);
    }
}
