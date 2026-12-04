<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use Archivable;

    protected $table = 'tbl_room_types';

    protected $fillable = ['name', 'description', 'capacity', 'archived'];

    public function rooms()
    {
        return $this->hasMany(Room::class, 'room_type_id');
    }
}
