<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun uji (password: password)
        User::create(['name' => 'Administrator', 'email' => 'admin@hotel.test', 'phone' => '081234567890', 'password' => 'password', 'role' => 'admin']);
        $budi = User::create(['name' => 'Budi Santoso', 'email' => 'customer@hotel.test', 'phone' => '081298765432', 'password' => 'password', 'role' => 'customer']);
        $siti = User::create(['name' => 'Siti Aminah', 'email' => 'siti@hotel.test', 'phone' => '081311223344', 'password' => 'password', 'role' => 'customer']);

        $types = [];
        foreach ([['Standard', 2], ['Superior', 2], ['Deluxe', 3], ['Suite', 4]] as [$name, $cap]) {
            $types[$name] = RoomType::create(['name' => $name, 'capacity' => $cap, 'description' => "Kamar tipe {$name}"]);
        }

        $hotels = [
            ['Hotel Mulia', 'Jakarta', 5, '021555001', 'Jl. Asia Afrika No. 1, Senayan, Jakarta'],
            ['Grand Aston', 'Semarang', 4, '024555002', 'Jl. Pemuda No. 10, Semarang'],
            ['Hotel Santika', 'Yogyakarta', 3, '0274555003', 'Jl. Malioboro No. 25, Yogyakarta'],
            ['The Kuta Resort', 'Bali', 5, '0361555004', 'Jl. Pantai Kuta No. 8, Kuta, Bali'],
            ['Pesona Bandung', 'Bandung', 3, '022555005', 'Jl. Braga No. 12, Bandung'],
        ];
        $prices = ['Standard' => 350000, 'Superior' => 500000, 'Deluxe' => 850000, 'Suite' => 1500000];

        $rooms = [];
        foreach ($hotels as $i => [$name, $city, $star, $phone, $address]) {
            $hotel = Hotel::create([
                'name' => $name, 'slug' => make_slug('tbl_hotels', $name), 'city' => $city,
                'address' => $address, 'phone' => $phone, 'star_rating' => $star,
                'description' => "{$name} adalah hotel bintang {$star} di {$city} dengan fasilitas lengkap dan pelayanan ramah.",
            ]);
            $n = 1;
            foreach (['Standard', 'Superior', 'Deluxe', 'Suite'] as $typeName) {
                $number = (string) (100 * ($i + 1) + $n++);
                $rooms[] = Room::create([
                    'hotel_id' => $hotel->id, 'room_type_id' => $types[$typeName]->id,
                    'room_number' => $number,
                    'slug' => make_slug('tbl_rooms', "{$name} {$typeName} {$number}"),
                    'price_per_night' => $prices[$typeName] + ($star * 10000),
                    'capacity' => $types[$typeName]->capacity,
                    'facilities' => 'AC, WiFi, TV, Kamar mandi dalam, Sarapan',
                ]);
            }
        }

        // Contoh booking + pembayaran
        $b1 = $this->book($budi, $rooms[2], now()->addDays(3), now()->addDays(5), 'confirmed');
        Payment::create(['booking_id' => $b1->id, 'payment_method' => 'transfer', 'amount' => $b1->total_price, 'status' => 'paid']);
        $this->book($siti, $rooms[4], now()->addDays(6), now()->addDays(8), 'pending');
    }

    private function book(User $user, Room $room, $in, $out, string $status): Booking
    {
        [$nights, $total] = Booking::calculate($room, $in, $out);

        return Booking::create([
            'user_id' => $user->id, 'room_id' => $room->id,
            'guest_name' => $user->name, 'guest_phone' => $user->phone,
            'check_in_date' => $in->toDateString(), 'check_out_date' => $out->toDateString(),
            'total_nights' => $nights, 'total_price' => $total, 'status' => $status,
        ]);
    }
}
