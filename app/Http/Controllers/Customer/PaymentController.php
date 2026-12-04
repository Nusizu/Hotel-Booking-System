<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function authorizeBooking(Booking $booking): void
    {
        abort_if($booking->archived, 404);
        abort_unless($booking->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
    }

    public function create(Booking $booking)
    {
        $this->authorizeBooking($booking);

        if ($booking->status === 'cancelled') {
            return redirect()->route('bookings.show', $booking)->with('error', 'Booking sudah dibatalkan.');
        }
        if ($booking->payment?->status === 'paid') {
            return redirect()->route('bookings.show', $booking)->with('success', 'Booking ini sudah dibayar.');
        }

        $booking->load(['room.hotel', 'room.roomType']);

        return view('customer.payments.create', compact('booking'));
    }

    /** Pembayaran simulasi: langsung berstatus paid, booking otomatis confirmed */
    public function store(Request $request, Booking $booking)
    {
        $this->authorizeBooking($booking);
        abort_if($booking->status === 'cancelled', 403);

        $data = $request->validate([
            'payment_method' => 'required|in:'.implode(',', array_keys(Payment::METHODS)),
        ]);

        Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            ['payment_method' => $data['payment_method'], 'amount' => $booking->total_price, 'status' => 'paid']
        );

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Pembayaran berhasil (simulasi). Booking Anda telah dikonfirmasi.');
    }
}
