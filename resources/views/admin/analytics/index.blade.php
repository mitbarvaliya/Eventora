@extends('layouts.admin')

@section('title', 'Analytics & reports')
@section('heading', 'Analytics & reports')

@section('content')
<div class="page-head">
    <div><h1>Analytics & reports</h1><p>Revenue, enquiries, conversion and popular packages.</p></div>
    <a href="{{ route('admin.analytics.export') }}" class="btn btn-secondary">Export CSV</a>
</div>

<div class="stat-grid">
    <div class="stat-card"><div class="stat-icon">₹</div><div><span>Paid revenue</span><strong>{{ money($revenue) }}</strong></div></div>
    <div class="stat-card"><div class="stat-icon">B</div><div><span>Bookings</span><strong>{{ $totalBookings }}</strong></div></div>
    <div class="stat-card"><div class="stat-icon">E</div><div><span>Enquiries</span><strong>{{ $totalEnquiries }}</strong></div></div>
    <div class="stat-card"><div class="stat-icon">%</div><div><span>Conversion</span><strong>{{ $conversion }}%</strong></div></div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-head"><h3>Monthly performance</h3></div>
        <div class="report-chart">
            @foreach($monthly as $month)
                <div class="report-col">
                    <div class="report-bar" style="height:{{ min(100, max(4, $month['enquiries'] * 10)) }}%"></div>
                    <small>{{ $month['label'] }}</small>
                    <span>{{ $month['enquiries'] }} enq · {{ $month['bookings'] }} book</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-head"><h3>Popular packages</h3></div>
        @forelse($popularPackages as $package)
            <div class="task-row"><div><strong>{{ $package->name }}</strong><p>{{ $package->bookings_count }} bookings</p></div><span class="badge badge-muted">{{ money($package->price) }}</span></div>
        @empty
            <p class="form-help">No packages yet.</p>
        @endforelse
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Status breakdown</h3></div>
    <div class="filter-chips">
        @forelse($statusBreakdown as $status => $count)
            <span class="chip active">{{ ucfirst($status) }}: {{ $count }}</span>
        @empty
            <span class="form-help">No bookings yet.</span>
        @endforelse
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Upcoming events</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Event</th><th>Date</th><th>City</th><th>Venue</th></tr></thead>
            <tbody>
                @forelse($upcomingEvents as $event)
                    <tr><td><strong>{{ $event->title }}</strong></td><td>{{ pretty_date($event->event_date) }}</td><td>{{ $event->city }}</td><td>{{ $event->venue }}</td></tr>
                @empty
                    <tr><td colspan="4" style="text-align:center;padding:30px;color:var(--admin-muted)">No upcoming events.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
