<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:30',
            'event_id' => 'nullable|exists:events,id',
            'event_type' => 'nullable|string|max:100',
            'event_date' => 'nullable|date',
            'guests' => 'nullable|integer|min:1',
            'city' => 'nullable|string|max:100',
            'message' => 'nullable|string|max:2000',
        ]);

        $event = $request->filled('event_id') ? Event::find($request->input('event_id')) : null;

        $reference = 'UTS-'.strtoupper(Str::random(7));

        $inquiry = Inquiry::create([
            'reference' => $reference,
            'event_id' => $event?->id,
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'event_type' => $request->input('event_type') ?: $event?->title,
            'event_date' => $request->input('event_date'),
            'guests' => $request->input('guests'),
            'city' => $request->input('city'),
            'message' => $request->input('message'),
        ]);

        queue_notification('New enquiry '.$reference, $inquiry->name.' enquired about '.($inquiry->event_type ?: 'an event').'.', 'email', setting('email'), $inquiry);
        queue_notification('Enquiry received', 'Hi '.$inquiry->name.', we received your enquiry '.$reference.'. Our team will contact you shortly.', 'sms', $inquiry->phone, $inquiry);

        return back()->with('success', 'Thank you, '.$request->input('name').'! Our team will call you within 24 hours. Reference: '.$reference);
    }
}
