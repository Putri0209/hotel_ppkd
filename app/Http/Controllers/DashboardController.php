<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms'       => Room::count(),
            'available_rooms'   => Room::where('status', 'available')->count(),
            'occupied_rooms'    => Room::where('status', 'occupied')->count(),
            'today_checkin'     => Reservation::whereDate('check_in_date', today())->whereIn('status', ['confirmed', 'checked_in'])->count(),
            'today_checkout'    => Reservation::whereDate('check_out_date', today())->where('status', 'checked_in')->count(),
            'total_guests'      => Guest::count(),
            'monthly_revenue'   => Reservation::whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->where('payment_status', 'paid')
                                    ->sum('total_amount'),
        ];

        $recent_reservations = Reservation::with(['guest', 'room.roomType', 'receptionist'])
            ->latest()
            ->take(8)
            ->get();

        $room_status = Room::with('roomType')
            ->orderBy('room_number')
            ->get()
            ->groupBy('floor');

        return view('dashboard.index', compact('stats', 'recent_reservations', 'room_status'));
    }
}