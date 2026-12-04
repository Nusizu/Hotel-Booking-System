<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\MakesHotelData;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use MakesHotelData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->makeAdmin());
    }

    protected function tearDown(): void
    {
        $this->cleanUploads();
        parent::tearDown();
    }

    private function hotelData(array $o = []): array
    {
        return $o + ['name' => 'Hotel Baru', 'city' => 'Bandung', 'address' => 'Jl. Braga 1', 'phone' => '022111',
            'star_rating' => 4, 'description' => 'Deskripsi'];
    }

    public function test_tambah_hotel_dengan_upload_gambar_format_nama_ymdhis(): void
    {
        $res = $this->post('/admin/hotels', $this->hotelData(['image' => UploadedFile::fake()->image('uji-hotel.jpg', 600, 400)]));

        $res->assertRedirect('/admin/hotels');
        $hotel = Hotel::where('name', 'Hotel Baru')->firstOrFail();
        $this->assertSame('hotel-baru', $hotel->slug);
        $this->assertMatchesRegularExpression('#^uploads/hotels/\d{14}-uji-hotel\.jpg$#', $hotel->img_url);
        $this->assertFileExists(public_path($hotel->img_url));
    }

    public function test_slug_hotel_unik_untuk_nama_yang_sama(): void
    {
        $this->post('/admin/hotels', $this->hotelData());
        $this->post('/admin/hotels', $this->hotelData());

        $this->assertSame(['hotel-baru', 'hotel-baru-2'], Hotel::orderBy('id')->pluck('slug')->all());
    }

    public function test_validasi_hotel_menolak_field_kosong_dan_file_bukan_gambar(): void
    {
        $this->from('/admin/hotels/create')->post('/admin/hotels', ['name' => '', 'star_rating' => 9])
            ->assertSessionHasErrors(['name', 'city', 'address', 'star_rating']);

        $this->post('/admin/hotels', $this->hotelData(['image' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf')]))
            ->assertSessionHasErrors('image');

        $this->post('/admin/hotels', $this->hotelData(['image' => UploadedFile::fake()->image('besar.jpg')->size(3000)]))
            ->assertSessionHasErrors('image');
        $this->assertSame(0, Hotel::count());
    }

    public function test_edit_hotel_mengganti_gambar_lama(): void
    {
        $this->post('/admin/hotels', $this->hotelData(['image' => UploadedFile::fake()->image('uji-lama.jpg')]));
        $hotel = Hotel::first();
        $old = public_path($hotel->img_url);

        sleep(1); // nama file memakai detik
        $this->put('/admin/hotels/'.$hotel->slug, $this->hotelData(['name' => 'Hotel Diubah', 'image' => UploadedFile::fake()->image('uji-baru.jpg')]))
            ->assertRedirect('/admin/hotels');

        $hotel->refresh();
        $this->assertSame('Hotel Diubah', $hotel->name);
        $this->assertFileDoesNotExist($old);
        $this->assertFileExists(public_path($hotel->img_url));
    }

    public function test_hapus_hotel_hanya_mengarsipkan_hotel_dan_kamarnya(): void
    {
        $hotel = $this->makeHotel();
        $room = $this->makeRoom($hotel);

        $this->delete('/admin/hotels/'.$hotel->slug)->assertSessionHas('success');

        $this->assertDatabaseHas('tbl_hotels', ['id' => $hotel->id, 'archived' => 1]);
        $this->assertDatabaseHas('tbl_rooms', ['id' => $room->id, 'archived' => 1]);
        $this->get('/admin/hotels')->assertDontSee($hotel->name);
    }

    public function test_room_type_crud_dan_nama_unik(): void
    {
        $this->post('/admin/room-types', ['name' => 'Suite', 'capacity' => 4])->assertRedirect('/admin/room-types');
        $this->post('/admin/room-types', ['name' => 'Suite', 'capacity' => 4])->assertSessionHasErrors('name');

        $type = RoomType::first();
        $this->put('/admin/room-types/'.$type->id, ['name' => 'Suite', 'capacity' => 5])->assertRedirect('/admin/room-types');
        $this->assertSame(5, $type->fresh()->capacity);
    }

    public function test_tipe_kamar_yang_dipakai_kamar_aktif_tidak_bisa_diarsipkan(): void
    {
        $room = $this->makeRoom();

        $this->delete('/admin/room-types/'.$room->room_type_id)->assertSessionHas('error');
        $this->assertDatabaseHas('tbl_room_types', ['id' => $room->room_type_id, 'archived' => 0]);
    }

    public function test_tambah_kamar_dan_nomor_kamar_unik_per_hotel(): void
    {
        $hotel = $this->makeHotel();
        $type = $this->makeType('Deluxe');
        $data = ['hotel_id' => $hotel->id, 'room_type_id' => $type->id, 'room_number' => '101', 'price_per_night' => 750000,
            'capacity' => 2, 'status' => 'available', 'facilities' => 'AC'];

        $this->post('/admin/rooms', $data)->assertRedirect('/admin/rooms');
        $this->post('/admin/rooms', $data)->assertSessionHasErrors('room_number');

        // nomor yang sama di hotel lain diperbolehkan
        $this->post('/admin/rooms', ['hotel_id' => $this->makeHotel()->id] + $data)->assertRedirect('/admin/rooms');
        $this->assertSame(2, Room::count());
    }

    public function test_validasi_harga_kamar_tidak_boleh_negatif(): void
    {
        $room = $this->makeRoom();
        $this->put('/admin/rooms/'.$room->slug, ['hotel_id' => $room->hotel_id, 'room_type_id' => $room->room_type_id,
            'room_number' => '101', 'price_per_night' => -5, 'capacity' => 2, 'status' => 'available'])
            ->assertSessionHasErrors('price_per_night');
    }

    public function test_crud_user_dan_tidak_bisa_arsip_diri_sendiri(): void
    {
        $this->post('/admin/users', ['name' => 'Siti', 'email' => 'siti@test.com', 'phone' => '081', 'role' => 'customer', 'password' => 'rahasia1'])
            ->assertRedirect('/admin/users');
        $siti = User::where('email', 'siti@test.com')->first();
        $this->assertTrue(password_verify('rahasia1', $siti->password));

        // password dikosongkan saat edit -> tidak berubah
        $this->put('/admin/users/'.$siti->id, ['name' => 'Siti B', 'email' => 'siti@test.com', 'phone' => '081', 'role' => 'customer', 'password' => ''])
            ->assertRedirect('/admin/users');
        $this->assertTrue(password_verify('rahasia1', $siti->fresh()->password));

        $this->delete('/admin/users/'.auth()->id())->assertSessionHas('error');
        $this->assertSame(0, (int) auth()->user()->fresh()->archived);
    }

    public function test_halaman_detail_admin_terbuka(): void
    {
        $room = $this->makeRoom();
        $cust = $this->makeCustomer();
        $b = $this->makeBooking($cust, $room, '2027-01-10', '2027-01-12');
        $p = $this->makePayment($b);

        foreach (["/admin/hotels/{$room->hotel->slug}", "/admin/room-types/{$room->room_type_id}", "/admin/rooms/{$room->slug}",
            "/admin/users/{$cust->id}", "/admin/bookings/{$b->id}", "/admin/payments/{$p->id}"] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_dashboard_menampilkan_statistik(): void
    {
        $room = $this->makeRoom();
        $cust = $this->makeCustomer();
        $b = $this->makeBooking($cust, $room, now()->addDay()->toDateString(), now()->addDays(3)->toDateString());
        $this->makePayment($b, 'paid');

        $res = $this->get('/admin/dashboard')->assertOk();
        $res->assertSee('Rp 1.000.000'); // 2 malam x 500.000 sudah dibayar
        $res->assertViewHas('stats', fn ($s) => $s['total_bookings'] === 1 && $s['revenue'] === 1000000 && $s['pending_bookings'] === 0);
    }
}
