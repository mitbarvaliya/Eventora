@extends('layouts.admin')

@section('title', 'Booking calendar')
@section('heading', 'Booking calendar')

@section('content')
<div class="page-head">
    <div><h1>Booking calendar</h1><p>Booked dates and manual blocks at a glance.</p></div>
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">All bookings</a>
</div>

<div class="calendar-toolbar">
    <a class="btn btn-secondary btn-sm" href="{{ route('admin.bookings.calendar', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}">← Previous</a>
    <h2>{{ $month->format('F Y') }}</h2>
    <a class="btn btn-secondary btn-sm" href="{{ route('admin.bookings.calendar', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}">Next →</a>
</div>

<div class="card">
    <div class="availability-calendar admin-calendar">
        @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
            <div class="calendar-weekday">{{ $dayName }}</div>
        @endforeach
        @foreach($days as $day)
            <div class="calendar-day {{ $day['in_month'] ? '' : 'muted' }} {{ $day['bookings']->isNotEmpty() || $day['blocks']->isNotEmpty() ? 'is-blocked' : 'is-available' }}">
                <strong>{{ $day['day'] }}</strong>
                @foreach($day['bookings'] as $booking)
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="calendar-booking" title="{{ $booking->customer_name }}">{{ $booking->reference }}</a>
                @endforeach
                @foreach($day['blocks'] as $block)
                    <small class="calendar-block">{{ $block->reason ?: 'Blocked' }}</small>
                @endforeach
            </div>
        @endforeach
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>This month ({{ $bookings->count() }})</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Reference</th><th>Customer</th><th>Date</th><th>Venue</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr><td><strong>{{ $booking->reference }}</strong></td><td>{{ $booking->customer_name }}</td><td>{{ pretty_date($booking->event_date) }}</td><td>{{ $booking->venue }}</td><td>{{ ucfirst($booking->status) }}</td><td><a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-primary btn-sm">Manage</a></td></tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--admin-muted)">No bookings this month.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
