<?php

namespace Tests\Concerns;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;

/** Helper pembuat data uji (tabel tbl_* tidak memakai factory bawaan Laravel). */
trait MakesHotelData
{
    protected function makeAdmin(array $o = []): User
    {
        return User::create($o + ['name' => 'Admin Uji', 'email' => 'admin'.uniqid().'@test.com', 'phone' => '081200000001', 'password' => 'password', 'role' => 'admin']);
    }

    protected function makeCustomer(array $o = []): User
    {
        return User::create($o + ['name' => 'Customer Uji', 'email' => 'cust'.uniqid().'@test.com', 'phone' => '081200000002', 'password' => 'password', 'role' => 'customer']);
    }

    protected function makeHotel(array $o = []): Hotel
    {
        $name = $o['name'] ?? 'Hotel Uji '.uniqid();

        return Hotel::create($o + ['name' => $name, 'slug' => make_slug('tbl_hotels', $name), 'city' => 'Semarang',
            'address' => 'Jl. Uji No. 1', 'phone' => '024555000', 'star_rating' => 4, 'description' => 'Hotel untuk pengujian']);
    }

    protected function makeType(string $name = null, int $capacity = 2): RoomType
    {
        return RoomType::create(['name' => $name ?? 'Tipe '.uniqid(), 'capacity' => $capacity]);
    }

    protected function makeRoom(Hotel $hotel = null, RoomType $type = null, array $o = []): Room
    {
        $hotel ??= $this->makeHotel();
        $type ??= $this->makeType();
        $number = $o['room_number'] ?? (string) random_int(100, 999);

        return Room::create($o + ['hotel_id' => $hotel->id, 'room_type_id' => $type->id, 'room_number' => $number,
            'slug' => make_slug('tbl_rooms', "{$hotel->name} {$type->name} {$number}"),
            'price_per_night' => 500000, 'capacity' => 2, 'facilities' => 'AC, WiFi', 'status' => 'available']);
    }

    protected function makeBooking(User $user, Room $room, string $in, string $out, string $status = 'pending'): Booking
    {
        [$n, $total] = Booking::calculate($room, $in, $out);

        return Booking::create(['user_id' => $user->id, 'room_id' => $room->id, 'guest_name' => $user->name,
            'guest_phone' => $user->phone, 'check_in_date' => $in, 'check_out_date' => $out,
            'total_nights' => $n, 'total_price' => $total, 'status' => $status]);
    }

    protected function makePayment(Booking $b, string $status = 'pending'): Payment
    {
        return Payment::create(['booking_id' => $b->id, 'payment_method' => 'transfer', 'amount' => $b->total_price, 'status' => $status]);
    }

    protected function cleanUploads(): void
    {
        foreach (['hotels', 'rooms', 'users'] as $dir) {
            foreach (glob(public_path("uploads/$dir/*-uji-*")) ?: [] as $f) {
                @unlink($f);
            }
        }
    }
}
