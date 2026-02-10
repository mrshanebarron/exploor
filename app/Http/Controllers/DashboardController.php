<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Provider;
use App\Models\Service;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_quotes' => Quote::count(),
            'draft_quotes' => Quote::where('status', 'draft')->count(),
            'sent_quotes' => Quote::where('status', 'sent')->count(),
            'accepted_quotes' => Quote::where('status', 'accepted')->count(),
            'total_revenue' => Quote::whereIn('status', ['accepted', 'converted'])->sum('total_price'),
            'total_cost' => Quote::whereIn('status', ['accepted', 'converted'])->sum('total_cost'),
            'active_reservations' => Reservation::whereIn('status', ['pending', 'confirmed', 'in_progress'])->count(),
            'providers' => Provider::where('is_active', true)->count(),
            'services' => Service::where('is_active', true)->count(),
            'pipeline_value' => Quote::where('status', 'sent')->sum('total_price'),
        ];

        $recentQuotes = Quote::with('user')->latest()->take(5)->get();
        $upcomingReservations = Reservation::with(['quote', 'user'])
            ->whereIn('status', ['confirmed', 'pending'])
            ->whereHas('quote', fn ($q) => $q->where('start_date', '>=', now()))
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentQuotes', 'upcomingReservations'));
    }
}
