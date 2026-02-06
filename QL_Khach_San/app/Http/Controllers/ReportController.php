<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? now()->endOfMonth()->toDateString();

        $revenue = Payment::whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->select(
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count'),
                DB::raw('DATE(paid_at) as date')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $revenueByMethod = Payment::whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->select(
                'payment_method',
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('payment_method')
            ->get();

        $bookingsByStatus = Booking::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                'status',
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('status')
            ->get();

        $roomOccupancy = Room::select(
                'rooms.type',
                DB::raw('COUNT(DISTINCT booking_rooms.room_id) as occupied_count'),
                DB::raw('COUNT(DISTINCT rooms.id) as total_count')
            )
            ->leftJoin('booking_rooms', function ($join) use ($startDate, $endDate) {
                $join->on('rooms.id', '=', 'booking_rooms.room_id')
                     ->join('bookings', 'booking_rooms.booking_id', '=', 'bookings.id')
                     ->where(function ($query) use ($startDate, $endDate) {
                         $query->whereBetween('bookings.check_in_date', [$startDate, $endDate])
                               ->orWhereBetween('bookings.check_out_date', [$startDate, $endDate])
                               ->orWhere(function ($q) use ($startDate, $endDate) {
                                   $q->where('bookings.check_in_date', '<=', $startDate)
                                     ->where('bookings.check_out_date', '>=', $endDate);
                               });
                     });
            })
            ->groupBy('rooms.type')
            ->get();

        // Doanh thu theo tháng
        $year = $request->year ?? now()->year;
        $revenueByMonth = Payment::whereYear('paid_at', $year)
            ->where('status', 'completed')
            ->whereNotNull('paid_at')
            ->select(
                DB::raw('MONTH(paid_at) as month'),
                DB::raw('YEAR(paid_at) as year'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'revenue',
            'revenueByMethod',
            'bookingsByStatus',
            'roomOccupancy',
            'revenueByMonth',
            'year'
        ));
    }
}
