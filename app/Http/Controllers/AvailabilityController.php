<?php

namespace App\Http\Controllers;

use App\Models\AvailabilityBlock;
use App\Models\Booking;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->string('month')->toString();
        $start = $month && Carbon::hasFormat($month, 'Y-m') ? Carbon::createFromFormat('Y-m', $month)->startOfMonth() : now()->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $bookings = Booking::whereBetween('event_date', [$start, $end])
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->get(['id', 'event_date', 'venue', 'customer_name', 'status']);

        $blocks = AvailabilityBlock::whereBetween('date', [$start, $end])->get(['id', 'date', 'venue', 'reason', 'staff_name']);

        $days = [];
        for ($cursor = (clone $start)->startOfWeek(); $cursor->lte((clone $end)->endOfWeek()); $cursor->addDay()) {
            $date = $cursor->toDateString();
            $dayBookings = $bookings->filter(fn ($booking) => $booking->event_date->toDateString() === $date);
            $dayBlocks = $blocks->filter(fn ($block) => $block->date->toDateString() === $date);
            $days[] = [
                'date' => $date,
                'day' => $cursor->day,
                'in_month' => $cursor->month === $start->month && $cursor->year === $start->year,
                'is_today' => $date === now()->toDateString(),
                'blocked' => $dayBookings->isNotEmpty() || $dayBlocks->isNotEmpty(),
                'label' => $dayBookings->isNotEmpty() ? 'Booked' : ($dayBlocks->isNotEmpty() ? 'Blocked' : 'Available'),
            ];
        }

        $venues = Event::active()->whereNotNull('venue')->distinct()->orderBy('venue')->pluck('venue');

        return view('availability.index', [
            'month' => $start,
            'days' => $days,
            'venues' => $venues,
            'bookings' => $bookings,
            'blocks' => $blocks,
        ]);
    }

    public function check(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'venue' => 'nullable|string|max:150',
        ]);

        $blocked = Booking::isDateBlocked($data['date'], $data['venue'] ?? null);

        return response()->json([
            'available' => ! $blocked,
            'message' => $blocked ? 'This date is not available.' : 'This date is available.',
        ]);
    }
}
