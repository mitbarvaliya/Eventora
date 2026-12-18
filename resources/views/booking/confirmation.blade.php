@extends('layouts.app')

@section('title', 'Booking '.$booking->reference.' | '.setting('site_name'))
@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Booking request received</h1>
        <p>Reference <strong>{{ $booking->reference }}</strong> for {{ $booking->customer_name }}.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Confirmation</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card">
            <div class="success-mark">✓</div>
            <h2>Thank you, {{ $booking->customer_name }}!</h2>
            <p>Your requested date is held while our team reviews the details. You can track timelines, tasks, documents and approvals in your private client portal.</p>
            <div class="detail-list">
                <div class="detail-item"><span>Event date</span><strong>{{ pretty_date($booking->event_date) }}</strong></div>
                <div class="detail-item"><span>Venue</span><strong>{{ $booking->venue }}</strong></div>
                <div class="detail-item"><span>Guests</span><strong>{{ $booking->guests }}</strong></div>
                <div class="detail-item"><span>Estimate</span><strong>{{ money($booking->total_price) }}</strong></div>
            </div>
            <div class="form-actions">
                <a href="{{ $booking->portalUrl() }}" class="btn btn-primary">Open client portal</a>
                <a href="{{ route('portal.calendar', $booking) }}" class="btn btn-secondary">Download calendar (.ics)</a>
                <a href="{{ route('home') }}" class="btn btn-secondary">Back to home</a>
            </div>
            <p class="form-help" style="margin-top:16px">Portal link: <a href="{{ $booking->portalUrl() }}">{{ $booking->portalUrl() }}</a></p>
        </div>
    </div>
</section>
@endsection
