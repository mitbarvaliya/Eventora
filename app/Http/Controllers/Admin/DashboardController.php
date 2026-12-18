<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\EventGallery;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'events' => Event::count(),
            'categories' => Category::count(),
            'new_inquiries' => Inquiry::where('status', 'new')->count(),
            'gallery_photos' => EventGallery::count(),
            'users' => User::count(),
            'published' => Event::where('is_active', true)->count(),
        ];

        $upcomingEvents = Event::where('is_active', true)
            ->whereNotNull('event_date')
            ->where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->take(5)
            ->get();

        $recentInquiries = Inquiry::latest()->take(6)->get();

        $months = collect(range(0, 5))->map(function ($offset) {
            return now()->subMonths(5 - $offset);
        });

        $counts = Inquiry::whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        $chart = [
            'labels' => $months->map->format('M')->all(),
            'data' => $months->map(fn ($month) => (int) ($counts[$month->month] ?? 0))->all(),
        ];

        $categoryStats = Category::withCount('events')->orderByDesc('events_count')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'upcomingEvents', 'recentInquiries', 'chart', 'categoryStats'));
    }
}
