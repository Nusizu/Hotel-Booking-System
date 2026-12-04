<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Archivable, Notifiable;

    protected $table = 'tbl_users';

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'img_url', 'archived'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id');
    }
}
