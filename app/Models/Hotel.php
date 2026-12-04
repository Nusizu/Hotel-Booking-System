<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use Archivable;

    protected $table = 'tbl_hotels';

    protected $fillable = ['name', 'slug', 'city', 'address', 'phone', 'star_rating', 'description', 'img_url', 'archived'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function rooms()
    {
        return $this->hasMany(Room::class, 'hotel_id');
    }
}
