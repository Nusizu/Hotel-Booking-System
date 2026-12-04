<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesHotelData;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use MakesHotelData, RefreshDatabase;

    private function futureDate(int $days): string
    {
        return now()->addDays($days)->toDateString();
    }

    public function test_customer_membuat_booking_total_dan_kode_benar(): void
    {
        $user = $this->makeCustomer();
        $room = $this->makeRoom(null, null, ['price_per_night' => 600000]);

        $res = $this->actingAs($user)->post("/rooms/{$room->slug}/book", [
            'guest_name' => 'Budi', 'guest_phone' => '081234567890',
            'check_in_date' => $this->futureDate(5), 'check_out_date' => $this->futureDate(8),
        ]);

        $b = Booking::firstOrFail();
        $res->assertRedirect(route('payments.create', $b));
        $this->assertSame(3, $b->total_nights);
        $this->assertSame(1800000, $b->total_price);
        $this->assertSame('pending', $b->status);
        $this->assertMatchesRegularExpression('/^BKG-\d{4}$/', $b->booking_code);
        $this->assertSame($user->id, $b->user_id);
    }

    public function test_booking_bentrok_tanggal_ditolak(): void
    {
        $room = $this->makeRoom();
        $this->makeBooking($this->makeCustomer(), $room, $this->futureDate(10), $this->futureDate(13), 'confirmed');

        $other = $this->makeCustomer();
        foreach ([[9, 11], [11, 12], [12, 15], [10, 13], [8, 20]] as [$in, $out]) {
            $this->actingAs($other)->post("/rooms/{$room->slug}/book", ['guest_name' => 'X', 'guest_phone' => '081',
                'check_in_date' => $this->futureDate($in), 'check_out_date' => $this->futureDate($out)])
                ->assertSessionHasErrors('check_in_date');
        }
        $this->assertSame(1, Booking::count());
    }

    public function test_check_out_sama_hari_dengan_booking_lain_diperbolehkan(): void
    {
        $room = $this->makeRoom();
        $this->makeBooking($this->makeCustomer(), $room, $this->futureDate(10), $this->futureDate(13), 'confirmed');

        $this->actingAs($this->makeCustomer())->post("/rooms/{$room->slug}/book", ['guest_name' => 'Y', 'guest_phone' => '081',
            'check_in_date' => $this->futureDate(13), 'check_out_date' => $this->futureDate(15)])
            ->assertSessionHasNoErrors();
        $this->assertSame(2, Booking::count());
    }

    public function test_booking_yang_dibatalkan_membebaskan_kamar(): void
    {
        $room = $this->makeRoom();
        $user = $this->makeCustomer();
        $b = $this->makeBooking($user, $room, $this->futureDate(10), $this->futureDate(12));

        $this->assertFalse(Booking::isAvailable($room->id, $this->futureDate(10), $this->futureDate(12)));
        $this->actingAs($user)->post("/bookings/{$b->id}/cancel")->assertSessionHas('success');
        $this->assertTrue(Booking::isAvailable($room->id, $this->futureDate(10), $this->futureDate(12)));
    }

    public function test_validasi_tanggal_booking(): void
    {
        $room = $this->makeRoom();
        $this->actingAs($this->makeCustomer());

        $this->post("/rooms/{$room->slug}/book", ['guest_name' => 'A', 'guest_phone' => '081',
            'check_in_date' => now()->subDay()->toDateString(), 'check_out_date' => $this->futureDate(2)])
            ->assertSessionHasErrors('check_in_date');

        $this->post("/rooms/{$room->slug}/book", ['guest_name' => 'A', 'guest_phone' => '081',
            'check_in_date' => $this->futureDate(5), 'check_out_date' => $this->futureDate(5)])
            ->assertSessionHasErrors('check_out_date');

        $this->post("/rooms/{$room->slug}/book", [])->assertSessionHasErrors(['guest_name', 'guest_phone', 'check_in_date', 'check_out_date']);
        $this->assertSame(0, Booking::count());
    }

    public function test_kamar_maintenance_tidak_bisa_dipesan(): void
    {
        $room = $this->makeRoom(null, null, ['status' => 'maintenance']);

        $this->actingAs($this->makeCustomer())->post("/rooms/{$room->slug}/book", ['guest_name' => 'A', 'guest_phone' => '081',
            'check_in_date' => $this->futureDate(5), 'check_out_date' => $this->futureDate(6)])->assertSessionHas('error');
        $this->assertSame(0, Booking::count());
    }

    public function test_pembayaran_paid_mengonfirmasi_booking_dan_nomor_invoice_benar(): void
    {
        $user = $this->makeCustomer();
        $b = $this->makeBooking($user, $this->makeRoom(), $this->futureDate(3), $this->futureDate(4));

        $this->actingAs($user)->post("/bookings/{$b->id}/pay", ['payment_method' => 'ewallet'])->assertRedirect(route('bookings.show', $b));

        $p = Payment::firstOrFail();
        $this->assertSame('paid', $p->status);
        $this->assertNotNull($p->paid_at);
        $this->assertSame($b->total_price, $p->amount);
        $this->assertMatchesRegularExpression('/^INV-\d{8}-\d{4}$/', $p->invoice_number);
        $this->assertSame('confirmed', $b->fresh()->status);
    }

    public function test_admin_mengubah_status_pembayaran_menyinkronkan_booking(): void
    {
        $b = $this->makeBooking($this->makeCustomer(), $this->makeRoom(), $this->futureDate(3), $this->futureDate(4));
        $p = $this->makePayment($b);
        $this->actingAs($this->makeAdmin());

        $this->put("/admin/payments/{$p->id}", ['payment_method' => 'cash', 'status' => 'paid']);
        $this->assertSame('confirmed', $b->fresh()->status);

        $this->put("/admin/payments/{$p->id}", ['payment_method' => 'cash', 'status' => 'failed']);
        $this->assertSame('pending', $b->fresh()->status);
        $this->assertNull($p->fresh()->paid_at);
    }

    public function test_pembayaran_booking_yang_dibatalkan_ditolak(): void
    {
        $user = $this->makeCustomer();
        $b = $this->makeBooking($user, $this->makeRoom(), $this->futureDate(3), $this->futureDate(4), 'cancelled');

        $this->actingAs($user)->post("/bookings/{$b->id}/pay", ['payment_method' => 'cash'])->assertForbidden();
        $this->assertSame(0, Payment::count());
    }

    public function test_booking_hanya_pending_yang_bisa_dibatalkan(): void
    {
        $user = $this->makeCustomer();
        $b = $this->makeBooking($user, $this->makeRoom(), $this->futureDate(3), $this->futureDate(4), 'confirmed');

        $this->actingAs($user)->post("/bookings/{$b->id}/cancel")->assertSessionHas('error');
        $this->assertSame('confirmed', $b->fresh()->status);
    }

    public function test_customer_tidak_bisa_mengakses_booking_dan_invoice_milik_orang_lain(): void
    {
        $owner = $this->makeCustomer();
        $b = $this->makeBooking($owner, $this->makeRoom(), $this->futureDate(3), $this->futureDate(4));
        $intruder = $this->makeCustomer();

        foreach (["/bookings/{$b->id}", "/bookings/{$b->id}/pay", "/bookings/{$b->id}/invoice", "/bookings/{$b->id}/invoice/pdf"] as $url) {
            $this->actingAs($intruder)->get($url)->assertForbidden();
        }
        $this->actingAs($intruder)->post("/bookings/{$b->id}/cancel")->assertForbidden();
        $this->actingAs($intruder)->post("/bookings/{$b->id}/pay", ['payment_method' => 'cash'])->assertForbidden();

        // pemilik dan admin boleh
        $this->actingAs($owner)->get("/bookings/{$b->id}")->assertOk();
        $this->actingAs($this->makeAdmin())->get("/bookings/{$b->id}/invoice")->assertOk();
    }

    public function test_riwayat_booking_hanya_milik_sendiri_dan_filter_status(): void
    {
        $me = $this->makeCustomer(['name' => 'Saya Sendiri']);
        $other = $this->makeCustomer(['name' => 'Orang Lain']);
        $room = $this->makeRoom();
        $this->makeBooking($me, $room, $this->futureDate(3), $this->futureDate(4));
        $this->makeBooking($other, $room, $this->futureDate(6), $this->futureDate(7));
        $this->makeBooking($me, $room, $this->futureDate(9), $this->futureDate(10), 'cancelled');

        $this->actingAs($me)->get('/bookings')->assertOk()->assertViewHas('bookings', fn ($p) => $p->total() === 2);
        $this->actingAs($me)->get('/bookings?status=cancelled')->assertViewHas('bookings', fn ($p) => $p->total() === 1);
    }

    public function test_endpoint_ajax_ketersediaan(): void
    {
        $room = $this->makeRoom(null, null, ['price_per_night' => 400000]);
        $this->makeBooking($this->makeCustomer(), $room, $this->futureDate(10), $this->futureDate(12), 'confirmed');
        $this->actingAs($this->makeCustomer());

        $this->getJson("/rooms/{$room->slug}/availability?check_in_date={$this->futureDate(1)}&check_out_date={$this->futureDate(3)}")
            ->assertOk()->assertJson(['available' => true, 'nights' => 2, 'total' => 800000, 'total_label' => 'Rp 800.000']);
        $this->getJson("/rooms/{$room->slug}/availability?check_in_date={$this->futureDate(11)}&check_out_date={$this->futureDate(13)}")
            ->assertOk()->assertJson(['available' => false]);
        $this->getJson("/rooms/{$room->slug}/availability?check_in_date={$this->futureDate(5)}&check_out_date={$this->futureDate(4)}")
            ->assertStatus(422);
    }

    public function test_invoice_pdf_dan_tampilan_invoice(): void
    {
        $user = $this->makeCustomer();
        $b = $this->makeBooking($user, $this->makeRoom(), $this->futureDate(3), $this->futureDate(4));
        $this->makePayment($b, 'paid');

        $pdf = $this->actingAs($user)->get("/bookings/{$b->id}/invoice/pdf");
        $pdf->assertOk();
        $this->assertSame('application/pdf', $pdf->headers->get('Content-Type'));
        $this->assertStringContainsString('invoice-'.$b->booking_code.'.pdf', $pdf->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());

        $this->actingAs($user)->get("/bookings/{$b->id}/invoice")->assertOk()->assertSee('LUNAS');
    }

    public function test_link_whatsapp_memakai_kode_negara_dan_pesan_ter_encode(): void
    {
        $user = $this->makeCustomer(['phone' => '0812-3456-7890']);
        $room = $this->makeRoom(null, null, ['price_per_night' => 500000]);
        $b = $this->makeBooking($user, $room, '2027-02-01', '2027-02-03');

        $url = $b->fresh()->whatsapp_customer_url;
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $url);
        $text = urldecode(substr($url, strlen('https://wa.me/6281234567890?text=')));
        $this->assertStringContainsString($b->booking_code, $text);
        $this->assertStringContainsString('1 Feb 2027', $text);
        $this->assertStringContainsString('Rp 1.000.000', $text);

        $hotelUrl = $b->fresh()->whatsapp_hotel_url;
        $this->assertStringStartsWith('https://wa.me/62', $hotelUrl);
    }

    public function test_format_angka_dan_tanggal(): void
    {
        $this->assertSame('10.000', fnumber(10000));
        $this->assertSame('Rp 1.250.000', rupiah(1250000));
        $this->assertSame('1 Feb 2026', fdate('2026-02-01'));
        $this->assertSame('-', fdate(null));
    }
}
