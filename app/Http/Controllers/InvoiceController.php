<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    private function load(Booking $booking): Booking
    {
        abort_if($booking->archived, 404);
        abort_unless($booking->user_id === auth()->id() || auth()->user()->isAdmin(), 403);

        return $booking->load(['user', 'room.hotel', 'room.roomType', 'payment']);
    }

    /** Tampilan invoice di browser (bisa dicetak) beserta status pembayaran */
    public function show(Booking $booking)
    {
        return view('invoices.show', ['booking' => $this->load($booking)]);
    }

    /** Unduh invoice dalam format PDF */
    public function download(Booking $booking)
    {
        $booking = $this->load($booking);

        return Pdf::loadView('invoices.booking', ['booking' => $booking])
            ->setPaper('a4')
            ->download('invoice-'.$booking->booking_code.'.pdf');
    }
}
