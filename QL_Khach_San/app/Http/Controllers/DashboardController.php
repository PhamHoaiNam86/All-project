<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'occupied_rooms' => Room::where('status', 'occupied')->count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'total_customers' => Customer::count(),
            'revenue_today' => Payment::whereDate('paid_at', today())->where('status', 'completed')->sum('amount'),
            'revenue_month' => Payment::whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->where('status', 'completed')
                ->sum('amount'),
        ];

        $recentBookings = Booking::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $upcomingCheckIns = Booking::with('customer')
            ->where('status', 'confirmed')
            ->whereDate('check_in_date', '>=', today())
            ->orderBy('check_in_date', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentBookings', 'upcomingCheckIns'));
    }
}
