<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\BookingDocument;
use App\Models\BookingMessage;
use App\Models\EventGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientPortalController extends Controller
{
    public function show(Booking $booking)
    {
        $booking->load(['event.galleries', 'package', 'customization', 'tasks', 'documents', 'messages', 'approvals', 'assignments.vendor']);

        return view('portal.show', compact('booking'));
    }

    public function message(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'sender_name' => 'required|string|max:120',
            'message' => 'required|string|max:2000',
        ]);

        BookingMessage::create([
            'booking_id' => $booking->id,
            'sender_name' => $data['sender_name'],
            'message' => $data['message'],
            'is_admin' => false,
        ]);

        queue_notification('New client message', $data['sender_name'].' sent a message for '.$booking->reference, 'email', setting('email'), $booking);

        return back()->with('success', 'Message sent to the Eventora team.');
    }

    public function document(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'title' => 'required|string|max:120',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $path = $request->file('file')->store('uploads/documents', 'public');

        BookingDocument::create([
            'booking_id' => $booking->id,
            'title' => $data['title'],
            'file' => $path,
            'uploaded_by' => 'client',
        ]);

        queue_notification('New document uploaded', $data['title'].' was uploaded for '.$booking->reference, 'in_app', null, $booking);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function approval(Request $request, Booking $booking, BookingApproval $approval)
    {
        if ($approval->booking_id !== $booking->id) {
            abort(404);
        }

        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'decision_note' => 'nullable|string|max:1000',
        ]);

        $approval->update([
            'status' => $data['status'],
            'decision_note' => $data['decision_note'] ?? null,
            'decided_at' => now(),
        ]);

        $statuses = $booking->approvals()->pluck('status');
        $booking->approval_status = $statuses->contains('rejected')
            ? 'rejected'
            : ($statuses->every(fn ($status) => $status === 'approved') ? 'approved' : 'pending');
        $booking->save();

        queue_notification('Approval updated', $approval->title.' was '.$data['status'].' for '.$booking->reference, 'email', setting('email'), $booking);

        return back()->with('success', 'Your response has been recorded.');
    }

    public function approvePhoto(Booking $booking, EventGallery $photo)
    {
        if (! $booking->event_id || $photo->event_id !== $booking->event_id) {
            abort(404);
        }

        $photo->update(['client_approved' => true]);

        queue_notification('Client approved a photo', $photo->caption ?: 'Gallery image '.$photo->id.' was approved for '.$booking->reference, 'in_app', null, $booking);

        return back()->with('success', 'Photo approved. Thank you!');
    }

    public function calendar(Booking $booking)
    {
        $details = $this->calendarDetails($booking);
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Eventora//Event Booking//EN',
            'CALSCALE:GREGORIAN',
            'BEGIN:VEVENT',
            'UID:'.$booking->reference.'@eventora.local',
            'DTSTAMP:'.now()->format('Ymd\THis\Z'),
            'DTSTART;VALUE=DATE:'.$details['start'],
            'DTEND;VALUE=DATE:'.$details['end'],
            'SUMMARY:'.$this->escape($details['title']),
            'DESCRIPTION:'.$this->escape($details['description']),
            'LOCATION:'.$this->escape($details['location']),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return response(implode("\r\n", $lines), 200)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="'.$booking->reference.'.ics"');
    }

    public function googleCalendar(Booking $booking)
    {
        $details = $this->calendarDetails($booking);

        return redirect()->away('https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => $details['title'],
            'dates' => $details['start'].'/'.$details['end'],
            'details' => $details['description'],
            'location' => $details['location'],
        ]));
    }

    public function outlookCalendar(Booking $booking)
    {
        $details = $this->calendarDetails($booking);

        return redirect()->away('https://outlook.live.com/calendar/0/deeplink/compose?'.http_build_query([
            'path' => '/calendar/action/compose',
            'rru' => 'addevent',
            'subject' => $details['title'],
            'startdt' => $booking->event_date->toDateString(),
            'enddt' => $booking->event_date->copy()->addDay()->toDateString(),
            'body' => $details['description'],
            'location' => $details['location'],
        ]));
    }

    private function calendarDetails(Booking $booking): array
    {
        return [
            'title' => $booking->event?->title ?: 'Eventora event '.$booking->reference,
            'start' => $booking->event_date->format('Ymd'),
            'end' => $booking->event_date->copy()->addDay()->format('Ymd'),
            'description' => 'Booking '.$booking->reference.'. Portal: '.$booking->portalUrl(),
            'location' => trim(($booking->venue ?? '').' '.($booking->city ?? '')),
        ];
    }

    private function escape(?string $value): string
    {
        return Str::of($value ?? '')
            ->replace('\\', '\\\\')
            ->replace(',', '\,')
            ->replace(';', '\;')
            ->replace("\n", '\\n')
            ->toString();
    }
}
