<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Expense;
use App\Models\Suite;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $startOfWeek = $today->copy()->startOfWeek();
        $endOfWeek = $today->copy()->endOfWeek();
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth = $today->copy()->endOfMonth();

        // Calculate occupancy rate
        $totalSuites = Suite::count();
        $occupiedToday = Booking::whereIn('status', Booking::COMPLETED_STATUSES)
            ->where('check_in', '<=', $today)
            ->where('check_out', '>', $today)
            ->distinct('suite_id')
            ->count('suite_id');

        $occupancyRate = $totalSuites > 0 ? ($occupiedToday / $totalSuites) * 100 : 0;

        // Calculate previous period for comparison
        $prevMonthStart = $startOfMonth->copy()->subMonth();
        $prevMonthEnd = $endOfMonth->copy()->subMonth();

        $prevMonthOccupancy = $this->calculateAverageOccupancy($prevMonthStart, $prevMonthEnd, $totalSuites);
        $occupancyChange = $prevMonthOccupancy > 0 ? (($occupancyRate - $prevMonthOccupancy) / $prevMonthOccupancy) * 100 : 0;

        // Calculate monthly revenue
        $monthlyRevenue = Booking::whereIn('status', Booking::COMPLETED_STATUSES)
            ->whereBetween('check_in', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');

        $prevMonthRevenue = Booking::whereIn('status', Booking::COMPLETED_STATUSES)
            ->whereBetween('check_in', [$prevMonthStart, $prevMonthEnd])
            ->sum('total_amount');

        $revenueChange = $prevMonthRevenue > 0 ? (($monthlyRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100 : 0;

        // Calculate ADR (Average Daily Rate)
        $confirmedBookings = Booking::whereIn('status', Booking::COMPLETED_STATUSES)
            ->whereBetween('check_in', [$startOfMonth, $endOfMonth])
            ->get();

        $totalNights = $confirmedBookings->sum(function ($booking) {
            return $booking->check_in->diffInDays($booking->check_out);
        });

        $adr = $totalNights > 0 ? $monthlyRevenue / $totalNights : 0;

        // Confirmed guests ready to check in (arrivals today or overdue)
        $pendingCheckIns = Booking::where('status', 'confirmed')
            ->where('check_in', '<=', $today)
            ->where('check_out', '>', $today)
            ->count();

        // Checked-in guests whose checkout date is today or earlier
        $dueCheckOuts = Booking::where('status', 'checked_in')
            ->where('check_out', '<=', $today)
            ->count();

        // Weekly occupancy forecast (next 7 days)
        $weeklyForecast = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $today->copy()->addDays($i);
            $occupied = Booking::whereIn('status', Booking::COMPLETED_STATUSES)
                ->where('check_in', '<=', $date)
                ->where('check_out', '>', $date)
                ->distinct('suite_id')
                ->count('suite_id');

            $weeklyForecast[] = [
                'day' => $date->format('D'),
                'date' => $date,
                'occupancy' => $totalSuites > 0 ? ($occupied / $totalSuites) * 100 : 0,
                'is_weekend' => in_array($date->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]),
            ];
        }

        // Recent bookings (last 10)
        $recentBookings = Booking::with('suite')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $totalBookings = Booking::count();

        // Room status summary
        $confirmedBookingsToday = Booking::whereIn('status', ['confirmed', 'checked_in'])
            ->where('check_in', '<=', $today)
            ->where('check_out', '>', $today)
            ->pluck('suite_id')
            ->toArray();

        $cleanRooms = $totalSuites - count($confirmedBookingsToday);
        $occupiedRooms = count($confirmedBookingsToday);

        // For demo purposes, distribute rooms into statuses
        $readyRooms = max(0, (int) floor($cleanRooms * 0.7));
        $inProgressRooms = max(0, (int) floor($cleanRooms * 0.2));
        $pendingCleanRooms = $cleanRooms - $readyRooms - $inProgressRooms;

        // Stats
        $stats = [
            'occupancy_rate' => round($occupancyRate, 1),
            'occupancy_change' => round($occupancyChange, 1),
            'occupied_count' => $occupiedToday,
            'total_suites' => $totalSuites,
            'monthly_revenue' => $monthlyRevenue,
            'revenue_change' => round($revenueChange, 1),
            'adr' => $adr,
            'pending_check_ins' => $pendingCheckIns,
            'due_check_outs' => $dueCheckOuts,
            'ready_rooms' => $readyRooms,
            'in_progress_rooms' => $inProgressRooms,
            'pending_clean_rooms' => $pendingCleanRooms,
        ];

        return view('dashboard.index', [
            'stats' => $stats,
            'weeklyForecast' => $weeklyForecast,
            'recentBookings' => $recentBookings,
            'totalBookings' => $totalBookings,
        ]);
    }

    private function calculateAverageOccupancy(Carbon $start, Carbon $end, int $totalSuites): float
    {
        if ($totalSuites === 0) {
            return 0;
        }

        $days = $start->diffInDays($end) + 1;
        $totalOccupancy = 0;

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $occupied = Booking::whereIn('status', Booking::COMPLETED_STATUSES)
                ->where('check_in', '<=', $date)
                ->where('check_out', '>', $date)
                ->distinct('suite_id')
                ->count('suite_id');

            $totalOccupancy += ($occupied / $totalSuites) * 100;
        }

        return $days > 0 ? $totalOccupancy / $days : 0;
    }
}
