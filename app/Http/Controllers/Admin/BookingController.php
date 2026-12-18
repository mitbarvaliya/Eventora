<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AvailabilityBlock;
use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\BookingMessage;
use App\Models\BookingTask;
use App\Models\Vendor;
use App\Models\VendorAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['event', 'package'])->latest();

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('reference', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('admin.bookings.index', [
            'bookings' => $query->paginate(15)->withQueryString(),
            'statuses' => ['pending', 'approved', 'completed', 'cancelled'],
        ]);
    }

    public function calendar(Request $request)
    {
        $month = $request->string('month')->toString();
        $start = $month && Carbon::hasFormat($month, 'Y-m') ? Carbon::createFromFormat('Y-m', $month)->startOfMonth() : now()->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $bookings = Booking::whereBetween('event_date', [$start, $end])->whereNotIn('status', ['cancelled'])->get();
        $blocks = AvailabilityBlock::whereBetween('date', [$start, $end])->get();

        $days = [];
        for ($cursor = (clone $start)->startOfWeek(); $cursor->lte((clone $end)->endOfWeek()); $cursor->addDay()) {
            $date = $cursor->toDateString();
            $dayBookings = $bookings->filter(fn ($booking) => $booking->event_date->toDateString() === $date);
            $dayBlocks = $blocks->filter(fn ($block) => $block->date->toDateString() === $date);
            $days[] = [
                'date' => $date,
                'day' => $cursor->day,
                'in_month' => $cursor->month === $start->month && $cursor->year === $start->year,
                'bookings' => $dayBookings,
                'blocks' => $dayBlocks,
            ];
        }

        return view('admin.bookings.calendar', ['month' => $start, 'days' => $days, 'bookings' => $bookings]);
    }

    public function show(Booking $booking)
    {
        $booking->load(['event', 'package', 'customization', 'tasks', 'documents', 'messages', 'approvals', 'assignments.vendor']);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'vendors' => Vendor::active()->orderBy('name')->get(),
        ]);
    }

    public function edit(Booking $booking)
    {
        return view('admin.bookings.edit', ['booking' => $booking]);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,approved,completed,cancelled',
            'approval_status' => 'required|in:pending,approved,rejected',
            'payment_status' => 'required|in:pending,paid,refunded',
            'payment_reference' => 'nullable|string|max:120',
            'notes' => 'nullable|string',
        ]);

        $wasPaid = $booking->payment_status === 'paid';
        $wasApproved = $booking->status === 'approved';
        $booking->update($data + ['paid_at' => $data['payment_status'] === 'paid' && ! $wasPaid ? now() : $booking->paid_at]);

        if (! $wasApproved && $data['status'] === 'approved') {
            queue_notification('Booking approved', 'Your booking '.$booking->reference.' has been approved.', 'email', $booking->email, $booking);
            queue_notification('Booking approved', 'Booking '.$booking->reference.' approved. Portal: '.$booking->portalUrl(), 'sms', $booking->phone, $booking);
        }

        if (! $wasPaid && $data['payment_status'] === 'paid') {
            queue_notification('Payment confirmation', 'Payment received for booking '.$booking->reference.' ('.$data['payment_reference'].').', 'email', $booking->email, $booking);
        }

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking updated.');
    }

    public function addTask(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'nullable|date',
        ]);

        BookingTask::create($data + ['booking_id' => $booking->id, 'sort_order' => $booking->tasks()->count() + 1]);

        queue_notification('New task added', $data['title'].' was added to booking '.$booking->reference, 'in_app', null, $booking);

        return back()->with('success', 'Task added.');
    }

    public function toggleTask(Booking $booking, BookingTask $task)
    {
        if ($task->booking_id !== $booking->id) {
            abort(404);
        }

        $task->update(['status' => $task->status === 'done' ? 'pending' : 'done']);

        return back()->with('success', 'Task status updated.');
    }

    public function assignVendor(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'role' => 'nullable|string|max:100',
            'assigned_date' => 'nullable|date',
            'status' => 'nullable|in:assigned,confirmed,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
        ]);

        $assignment = VendorAssignment::create($data + ['booking_id' => $booking->id, 'status' => $data['status'] ?? 'assigned']);
        $assignment->load('vendor');

        queue_notification('Vendor assignment', $assignment->vendor->name.' was assigned to '.$booking->reference, 'whatsapp', $assignment->vendor->phone, $booking);

        return back()->with('success', 'Vendor assigned.');
    }

    public function removeAssignment(Booking $booking, VendorAssignment $assignment)
    {
        if ($assignment->booking_id !== $booking->id) {
            abort(404);
        }

        $assignment->delete();

        return back()->with('success', 'Vendor assignment removed.');
    }

    public function sendMessage(Request $request, Booking $booking)
    {
        $data = $request->validate(['message' => 'required|string|max:2000']);

        BookingMessage::create([
            'booking_id' => $booking->id,
            'sender_name' => 'Eventora team',
            'message' => $data['message'],
            'is_admin' => true,
        ]);

        queue_notification('Message from Eventora', $data['message'], 'email', $booking->email, $booking);

        return back()->with('success', 'Message sent.');
    }

    public function decideApproval(Request $request, Booking $booking, BookingApproval $approval)
    {
        if ($approval->booking_id !== $booking->id) {
            abort(404);
        }

        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'decision_note' => 'nullable|string|max:1000',
        ]);

        $approval->update($data + ['decided_at' => now()]);

        return back()->with('success', 'Approval updated.');
    }
}
