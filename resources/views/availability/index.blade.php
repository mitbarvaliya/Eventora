@extends('layouts.app')

@section('title', 'Availability calendar | '.setting('site_name'))
@section('description', 'Check available dates for Eventora weddings, parties and corporate celebrations.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Availability calendar</h1>
        <p>See which dates are open before you plan. Booked and blocked dates are marked below.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Availability</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="calendar-toolbar">
            <a class="btn btn-secondary btn-sm" href="{{ route('availability.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}">← Previous</a>
            <h2>{{ $month->format('F Y') }}</h2>
            <a class="btn btn-secondary btn-sm" href="{{ route('availability.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}">Next →</a>
        </div>

        <div class="calendar-legend">
            <span><i class="legend-dot available"></i> Available</span>
            <span><i class="legend-dot booked"></i> Booked</span>
            <span><i class="legend-dot blocked"></i> Blocked</span>
            <span><i class="legend-dot today"></i> Today</span>
        </div>

        <div class="availability-calendar">
            @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
                <div class="calendar-weekday">{{ $dayName }}</div>
            @endforeach

            @foreach($days as $day)
                <div class="calendar-day {{ $day['in_month'] ? '' : 'muted' }} {{ $day['blocked'] ? 'is-blocked' : 'is-available' }} {{ $day['is_today'] ? 'is-today' : '' }}">
                    <strong>{{ $day['day'] }}</strong>
                    <small>{{ $day['label'] }}</small>
                </div>
            @endforeach
        </div>

        <div class="calendar-cta">
            <div><h3>Found your date?</h3><p>Start a booking and we will hold the date while your plan is finalised.</p></div>
            <a href="{{ route('booking.create') }}" class="btn btn-primary">Plan my event</a>
        </div>
    </div>
</section>
@endsection
