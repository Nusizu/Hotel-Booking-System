<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use Archivable;

    public const STATUSES = ['pending', 'confirmed', 'cancelled', 'completed'];

    protected $table = 'tbl_bookings';

    protected $fillable = [
        'booking_code', 'user_id', 'room_id', 'guest_name', 'guest_phone',
        'check_in_date', 'check_out_date', 'total_nights', 'total_price',
        'notes', 'status', 'archived',
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'total_nights' => 'integer',
        'total_price' => 'integer',
    ];

    protected static function booted(): void
    {
        // Kode sementara agar lolos NOT NULL, lalu diganti BKG-0001 setelah id terbentuk
        static::creating(function (Booking $b) {
            $b->booking_code = $b->booking_code ?: 'TMP'.Str::random(10);
        });

        static::created(function (Booking $b) {
            $b->booking_code = 'BKG-'.str_pad($b->id, 4, '0', STR_PAD_LEFT);
            $b->saveQuietly();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'booking_id');
    }

    /**
     * Kamar tersedia jika tidak ada booking aktif (bukan cancelled) yang tanggalnya tumpang tindih:
     * existing.check_in < baru.check_out DAN existing.check_out > baru.check_in
     */
    public static function isAvailable(int $roomId, $checkIn, $checkOut, ?int $ignoreId = null): bool
    {
        return ! static::active()
            ->where('room_id', $roomId)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereDate('check_in_date', '<', Carbon::parse($checkOut)->toDateString())
            ->whereDate('check_out_date', '>', Carbon::parse($checkIn)->toDateString())
            ->exists();
    }

    /** @return array{0:int,1:int} [jumlah malam, total harga] */
    public static function calculate(Room $room, $checkIn, $checkOut): array
    {
        // startOfDay + abs + round: aman untuk Carbon 2 maupun Carbon 3
        $nights = max(1, (int) round(abs(
            Carbon::parse($checkIn)->startOfDay()->diffInDays(Carbon::parse($checkOut)->startOfDay())
        )));

        return [$nights, $nights * (int) $room->price_per_night];
    }

    /** Pesan WhatsApp berisi detail booking */
    public function whatsappMessage(): string
    {
        $room = $this->room;

        return "Halo {$this->guest_name}, berikut detail booking Anda:\n"
            ."Kode: {$this->booking_code}\n"
            ."Hotel: {$room->hotel->name}\n"
            ."Kamar: {$room->roomType->name} ({$room->room_number})\n"
            .'Check-in: '.fdate($this->check_in_date)."\n"
            .'Check-out: '.fdate($this->check_out_date)."\n"
            ."Total: ".rupiah($this->total_price)."\n"
            .'Status: '.ucfirst($this->status);
    }

    /** Link WhatsApp ke tamu (dipakai admin) */
    public function getWhatsappCustomerUrlAttribute(): string
    {
        return 'https://wa.me/'.wa_phone($this->guest_phone).'?text='.rawurlencode($this->whatsappMessage());
    }

    /** Link WhatsApp ke hotel (dipakai customer), null jika hotel belum punya nomor */
    public function getWhatsappHotelUrlAttribute(): ?string
    {
        $hotel = $this->room->hotel;
        if (! $hotel->phone) {
            return null;
        }
        $text = "Halo {$hotel->name}, saya ingin konfirmasi booking {$this->booking_code} atas nama {$this->guest_name}.";

        return 'https://wa.me/'.wa_phone($hotel->phone).'?text='.rawurlencode($text);
    }
}
