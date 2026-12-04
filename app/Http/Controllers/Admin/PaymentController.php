<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    private function rules(): array
    {
        return [
            'payment_method' => 'required|in:'.implode(',', array_keys(Payment::METHODS)),
            'status' => 'required|in:'.implode(',', Payment::STATUSES),
        ];
    }

    public function index()
    {
        // JOIN: payments + bookings + users + rooms + hotels
        $payments = DB::table('tbl_payments as p')
            ->join('tbl_bookings as b', 'b.id', '=', 'p.booking_id')
            ->join('tbl_users as u', 'u.id', '=', 'b.user_id')
            ->join('tbl_rooms as r', 'r.id', '=', 'b.room_id')
            ->join('tbl_hotels as h', 'h.id', '=', 'r.hotel_id')
            ->where('p.archived', 0)
            ->select('p.id', 'p.invoice_number', 'p.payment_method', 'p.amount', 'p.status', 'p.paid_at',
                'b.booking_code', 'u.name as customer', 'h.name as hotel')
            ->orderByDesc('p.id')->get();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        // Hanya booking aktif yang belum punya pembayaran
        $bookings = Booking::active()->whereDoesntHave('payment')
            ->where('status', '!=', 'cancelled')
            ->with(['user', 'room.hotel'])->latest('id')->get();

        return view('payments.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'booking_id' => 'required|exists:tbl_bookings,id|unique:tbl_payments,booking_id',
        ], ['booking_id.unique' => 'Booking ini sudah memiliki pembayaran.']);

        $data['amount'] = Booking::findOrFail($data['booking_id'])->total_price;
        Payment::create($data);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function show(Payment $payment)
    {
        abort_if($payment->archived, 404);
        $payment->load(['booking.user', 'booking.room.hotel', 'booking.room.roomType']);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        abort_if($payment->archived, 404);
        $payment->load('booking.user');

        return view('payments.edit', ['row' => $payment]);
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update($request->validate($this->rules()));

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        $payment->archive();

        return back()->with('success', 'Pembayaran berhasil diarsipkan.');
    }
}
