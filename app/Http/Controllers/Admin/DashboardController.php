<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'total_bookings' => Booking::active()->count(),
            // Kamar aktif, status available, dan tidak sedang dipakai booking aktif hari ini
            'rooms_available' => Room::active()->where('status', 'available')
                ->whereHas('hotel', fn ($q) => $q->active())
                ->whereDoesntHave('bookings', fn ($q) => $q->active()
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->whereDate('check_in_date', '<=', $today)
                    ->whereDate('check_out_date', '>', $today))
                ->count(),
            'total_hotels' => Hotel::active()->count(),
            'revenue' => (int) Payment::active()->where('status', 'paid')->sum('amount'),
            'pending_bookings' => Booking::active()->where('status', 'pending')->count(),
            'checkin_today' => Booking::active()->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('check_in_date', $today)->count(),
            'customers' => User::active()->where('role', 'customer')->count(),
            'month_revenue' => (int) Payment::active()->where('status', 'paid')
                ->whereYear('paid_at', now()->year)->whereMonth('paid_at', now()->month)->sum('amount'),
        ];

        // ----- Data chart: 6 bulan terakhir -----
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $start = $months->first();

        $bookingByMonth = Booking::active()->where('created_at', '>=', $start)->get(['created_at'])
            ->groupBy(fn ($b) => $b->created_at->format('Y-m'))->map->count();

        $revenueByMonth = Payment::active()->where('status', 'paid')->where('paid_at', '>=', $start)
            ->get(['paid_at', 'amount'])
            ->groupBy(fn ($p) => $p->paid_at->format('Y-m'))->map(fn ($g) => $g->sum('amount'));

        $statusCounts = Booking::active()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $chart = [
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M Y'))->values(),
            'bookings' => $months->map(fn ($m) => (int) ($bookingByMonth[$m->format('Y-m')] ?? 0))->values(),
            'revenue' => $months->map(fn ($m) => (int) ($revenueByMonth[$m->format('Y-m')] ?? 0))->values(),
            'status_labels' => collect(Booking::STATUSES)->map(fn ($s) => ucfirst($s))->values(),
            'status' => collect(Booking::STATUSES)->map(fn ($s) => (int) ($statusCounts[$s] ?? 0))->values(),
        ];

        // ----- Booking terbaru (JOIN lintas tabel) -----
        $recentBookings = DB::table('tbl_bookings as b')
            ->join('tbl_users as u', 'u.id', '=', 'b.user_id')
            ->join('tbl_rooms as r', 'r.id', '=', 'b.room_id')
            ->join('tbl_hotels as h', 'h.id', '=', 'r.hotel_id')
            ->join('tbl_room_types as t', 't.id', '=', 'r.room_type_id')
            ->leftJoin('tbl_payments as p', 'p.booking_id', '=', 'b.id')
            ->where('b.archived', 0)
            ->select('b.id', 'b.booking_code', 'b.guest_phone', 'b.check_in_date', 'b.total_price', 'b.status',
                'u.name as customer', 'h.name as hotel', 't.name as room_type', 'r.room_number',
                'p.status as payment_status')
            ->orderByDesc('b.id')
            ->limit(6)
            ->get();

        // ----- Hotel terlaris -----
        $topHotels = DB::table('tbl_hotels as h')
            ->join('tbl_rooms as r', 'r.hotel_id', '=', 'h.id')
            ->join('tbl_bookings as b', 'b.room_id', '=', 'r.id')
            ->where('b.archived', 0)->where('b.status', '!=', 'cancelled')
            ->groupBy('h.id', 'h.name', 'h.city')
            ->select('h.name', 'h.city', DB::raw('count(b.id) as total_bookings'), DB::raw('sum(b.total_price) as total_value'))
            ->orderByDesc('total_bookings')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('stats', 'chart', 'recentBookings', 'topHotels'));
    }
}
