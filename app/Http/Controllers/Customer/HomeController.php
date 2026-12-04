<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;

class HomeController extends Controller
{
    /** Landing page: hero + pencarian, kota populer, hotel pilihan, cara pesan */
    public function index()
    {
        $featured = Hotel::active()
            ->withMin(['rooms as min_price' => fn ($q) => $q->active()->where('status', 'available')], 'price_per_night')
            ->orderByDesc('star_rating')->orderByDesc('id')
            ->take(6)->get();

        $cities = Hotel::active()->select('city')->distinct()->orderBy('city')->pluck('city');

        $stats = [
            'hotels' => Hotel::active()->count(),
            'rooms' => Room::active()->count(),
            'cities' => $cities->count(),
        ];

        return view('customer.home', compact('featured', 'cities', 'stats'));
    }
}
