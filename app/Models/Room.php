<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use Archivable;

    protected $table = 'tbl_rooms';

    protected $fillable = [
        'hotel_id', 'room_type_id', 'room_number', 'slug', 'price_per_night',
        'capacity', 'facilities', 'img_url', 'status', 'archived',
    ];

    protected $casts = ['price_per_night' => 'integer'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'room_id');
    }
}
