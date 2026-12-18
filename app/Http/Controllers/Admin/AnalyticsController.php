<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Inquiry;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        $bookings = Booking::all();
        $enquiries = Inquiry::all();
        $revenue = (float) $bookings->where('payment_status', 'paid')->sum('total_price');

        $popularPackages = Package::withCount('bookings')->orderByDesc('bookings_count')->limit(5)->get();
        $monthly = collect();

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $key = $month->format('Y-m');
            $monthly->push([
                'label' => $month->format('M Y'),
                'enquiries' => $enquiries->filter(fn ($item) => $item->created_at->format('Y-m') === $key)->count(),
                'bookings' => $bookings->filter(fn ($item) => $item->created_at->format('Y-m') === $key)->count(),
                'revenue' => (float) $bookings->filter(fn ($item) => $item->created_at->format('Y-m') === $key && $item->payment_status === 'paid')->sum('total_price'),
            ]);
        }

        return view('admin.analytics.index', [
            'totalBookings' => $bookings->count(),
            'totalEnquiries' => $enquiries->count(),
            'conversion' => $enquiries->count() ? round($bookings->count() / $enquiries->count() * 100, 1) : 0,
            'revenue' => $revenue,
            'popularPackages' => $popularPackages,
            'monthly' => $monthly,
            'upcomingEvents' => Event::active()->whereDate('event_date', '>=', now())->orderBy('event_date')->limit(5)->get(),
            'statusBreakdown' => $bookings->groupBy('status')->map->count(),
        ]);
    }

    public function export(Request $request)
    {
        $start = $request->string('start')->toString();
        $end = $request->string('end')->toString();

        $query = Booking::query();

        if ($start && Carbon::hasFormat($start, 'Y-m-d')) {
            $query->whereDate('created_at', '>=', $start);
        }

        if ($end && Carbon::hasFormat($end, 'Y-m-d')) {
            $query->whereDate('created_at', '<=', $end);
        }

        $rows = $query->orderBy('created_at')->get([
            'reference', 'customer_name', 'email', 'phone', 'event_date',
            'venue', 'guests', 'total_price', 'payment_status', 'status', 'created_at',
        ]);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Reference', 'Customer', 'Email', 'Phone', 'Event date', 'Venue', 'Guests', 'Total', 'Payment', 'Status', 'Created']);

        foreach ($rows as $row) {
            fputcsv($handle, [
                $row->reference, $row->customer_name, $row->email, $row->phone,
                $row->event_date?->toDateString(), $row->venue, $row->guests,
                $row->total_price, $row->payment_status, $row->status,
                $row->created_at->format('Y-m-d H:i:s'),
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content, 200)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="eventora-report.csv"');
    }
}
