<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $today = now(config('app.timezone'))->toDateString();

        $bookingStats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'upcoming' => Booking::whereDate('tour_date', '>=', $today)
                ->where('status', '!=', 'cancelled')
                ->count(),
        ];

        $reviewStats = [
            'total' => Review::count(),
            'visible' => Review::where('is_visible', true)->count(),
            'hidden' => Review::where('is_visible', false)->count(),
            'avg' => round(Review::where('is_visible', true)->avg('rating') ?? 0, 1),
        ];

        $recentBookings = Booking::orderByDesc('created_at')->limit(6)->get();
        $upcomingBookings = Booking::whereDate('tour_date', '>=', $today)
            ->where('status', '!=', 'cancelled')
            ->orderBy('tour_date')
            ->limit(5)
            ->get();
        $pendingReviews = Review::where('is_visible', false)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'bookingStats',
            'reviewStats',
            'recentBookings',
            'upcomingBookings',
            'pendingReviews'
        ));
    }
}
