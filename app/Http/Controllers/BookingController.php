<?php

namespace App\Http\Controllers;

use App\Models\AvailabilityBlock;
use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\BookingCustomization;
use App\Models\BookingTask;
use App\Models\Event;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $events = Event::active()->orderBy('title')->get(['id', 'title', 'venue', 'city', 'starting_price']);
        $packages = Package::active()->orderBy('sort_order')->get();
        $selectedEvent = $request->filled('event') ? Event::find($request->integer('event')) : null;

        return view('booking.create', [
            'events' => $events,
            'packages' => $packages,
            'selectedEvent' => $selectedEvent,
            'selectedDate' => $request->string('date')->toString(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:30',
            'event_id' => 'nullable|exists:events,id',
            'package_id' => 'nullable|exists:packages,id',
            'event_date' => 'required|date|after_or_equal:today',
            'event_time' => 'nullable|string|max:40',
            'venue' => 'required|string|max:150',
            'city' => 'nullable|string|max:80',
            'guests' => 'required|integer|min:1|max:10000',
            'theme' => 'required|string|max:60',
            'color_primary' => 'nullable|string|max:20',
            'color_secondary' => 'nullable|string|max:20',
            'menu' => 'required|string|max:60',
            'decor' => 'required|string|max:60',
            'add_ons' => 'nullable|array',
            'add_ons.*' => 'string|max:60',
            'notes' => 'nullable|string|max:2000',
        ]);

        if (Booking::isDateBlocked($data['event_date'], $data['venue'])) {
            return back()->withInput()->with('error', 'That date is already booked or blocked. Please choose another date.');
        }

        $event = isset($data['event_id']) ? Event::find($data['event_id']) : null;
        $package = isset($data['package_id']) ? Package::find($data['package_id']) : null;
        $basePrice = (float) ($package->price ?? $event->starting_price ?? 0);
        $estimate = $this->estimate($request, $basePrice);

        $booking = Booking::create([
            'reference' => 'EVT-'.strtoupper(Str::random(8)),
            'portal_token' => Str::random(40),
            'user_id' => auth()->id(),
            'event_id' => $event?->id,
            'package_id' => $package?->id,
            'customer_name' => $data['customer_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'event_date' => $data['event_date'],
            'event_time' => $data['event_time'] ?: '7:00 PM',
            'venue' => $data['venue'],
            'city' => $data['city'],
            'guests' => $data['guests'],
            'base_price' => $basePrice,
            'customization_price' => $estimate - $basePrice,
            'total_price' => $estimate,
            'status' => 'pending',
            'approval_status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        BookingCustomization::create([
            'booking_id' => $booking->id,
            'guest_count' => $data['guests'],
            'theme' => $data['theme'],
            'colors' => array_filter([$data['color_primary'] ?? null, $data['color_secondary'] ?? null]),
            'menu' => [$data['menu']],
            'decor' => [$data['decor']],
            'add_ons' => $data['add_ons'] ?? [],
            'estimate' => $estimate,
            'notes' => $data['notes'] ?? null,
        ]);

        BookingApproval::create([
            'booking_id' => $booking->id,
            'title' => 'Confirm event date and venue',
            'description' => 'Approve the requested date, time and venue before final confirmation.',
        ]);
        BookingApproval::create([
            'booking_id' => $booking->id,
            'title' => 'Approve design and estimate',
            'description' => 'Approve the theme, menu, decor and estimated cost.',
        ]);

        foreach ([
            'Share venue and date proof' => 'Upload any venue confirmation or inspiration images.',
            'Confirm guest list' => 'Finalise the guest count with the Eventora team.',
            'Approve final menu' => 'Review and approve the menu proposal in the client portal.',
        ] as $title => $description) {
            BookingTask::create([
                'booking_id' => $booking->id,
                'title' => $title,
                'description' => $description,
                'sort_order' => $booking->tasks()->count() + 1,
            ]);
        }

        AvailabilityBlock::create([
            'date' => $data['event_date'],
            'venue' => $data['venue'],
            'reason' => 'Booking '.$booking->reference,
            'source' => 'booking',
            'booking_id' => $booking->id,
        ]);

        queue_notification('New booking received', $booking->reference.' - '.$booking->customer_name.' for '.$booking->event_date->format('d M Y'), 'email', setting('email'), $booking);
        queue_notification('Booking request received', 'Hi '.$booking->customer_name.', we received your booking '.$booking->reference.'. Track it in your client portal.', 'sms', $booking->phone, $booking);

        return redirect()->route('booking.confirmation', $booking)->with('success', 'Booking request submitted successfully.');
    }

    public function confirmation(Booking $booking)
    {
        return view('booking.confirmation', compact('booking'));
    }

    private function estimate(Request $request, float $basePrice): float
    {
        $guests = max(0, (int) $request->input('guests', 0));
        $themePrices = ['classic' => 0, 'floral' => 12000, 'royal' => 25000, 'boho' => 9000];
        $menuPrices = ['standard' => 0, 'premium' => 650, 'luxury' => 1100];
        $decorPrices = ['minimal' => 0, 'elegant' => 18000, 'grand' => 40000];
        $addOnPrices = ['photography' => 15000, 'entertainment' => 20000, 'live_band' => 18000, 'makeup' => 8000];

        $total = $basePrice + ($guests * 450);
        $total += $themePrices[$request->input('theme')] ?? 0;
        $total += ($menuPrices[$request->input('menu')] ?? 0) * $guests;
        $total += $decorPrices[$request->input('decor')] ?? 0;

        foreach ($request->input('add_ons', []) as $addOn) {
            $total += $addOnPrices[$addOn] ?? 0;
        }

        return round($total, 2);
    }
}
