@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="page-head">
    <div><h1>Good {{ now()->format('A') === 'AM' ? 'morning' : 'evening' }}, {{ auth()->user()->name }}</h1><p>Here is what is happening with your event website today.</p></div>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-primary">Visit website</a>
</div>

<div class="stat-grid">
    <div class="stat-card"><div class="stat-icon">E</div><div><span>Total events</span><strong>{{ $stats['events'] }}</strong></div></div>
    <div class="stat-card"><div class="stat-icon">C</div><div><span>Categories</span><strong>{{ $stats['categories'] }}</strong></div></div>
    <div class="stat-card"><div class="stat-icon">N</div><div><span>New enquiries</span><strong>{{ $stats['new_inquiries'] }}</strong></div></div>
    <div class="stat-card"><div class="stat-icon">P</div><div><span>Published events</span><strong>{{ $stats['published'] }}</strong></div></div>
    <div class="stat-card"><div class="stat-icon">G</div><div><span>Gallery photos</span><strong>{{ $stats['gallery_photos'] }}</strong></div></div>
    <div class="stat-card"><div class="stat-icon">U</div><div><span>Admin users</span><strong>{{ $stats['users'] }}</strong></div></div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-head"><h3>Enquiries this year</h3><a href="{{ route('admin.inquiries.index') }}" class="btn btn-secondary btn-sm">View all</a></div>
        <div class="chart">
            @foreach($chart['labels'] as $index => $label)
                @php($height = min(100, max(4, $chart['data'][$index] * 18)))
                <div class="chart-col"><div class="chart-bar" style="height:{{ $height }}%"><span>{{ $chart['data'][$index] }}</span></div><small>{{ $label }}</small></div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-head"><h3>Top categories</h3></div>
        @forelse($categoryStats as $category)
            <div style="display:flex;justify-content:space-between;gap:10px;padding:10px 0;border-bottom:1px solid var(--admin-line);font-size:.86rem">
                <span>{{ $category->name }}</span><strong>{{ $category->events_count }} events</strong>
            </div>
        @empty
            <p style="color:var(--admin-muted)">No categories yet.</p>
        @endforelse
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Upcoming events</h3><a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-sm">Manage events</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Event</th><th>City</th><th>Date</th><th>Guests</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($upcomingEvents as $event)
                    <tr>
                        <td><strong>{{ $event->title }}</strong></td>
                        <td>{{ $event->city }}</td>
                        <td>{{ pretty_date($event->event_date) }}</td>
                        <td>{{ $event->guests ? number_format($event->guests) : '—' }}</td>
                        <td>{!! table_cell($event, ['key' => 'is_active', 'format' => 'bool']) !!}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--admin-muted)">No upcoming events found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Recent enquiries</h3><a href="{{ route('admin.inquiries.index') }}" class="btn btn-primary btn-sm">View all enquiries</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Reference</th><th>Client</th><th>Event type</th><th>Received</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($recentInquiries as $inquiry)
                    <tr>
                        <td>{{ $inquiry->reference }}</td>
                        <td><strong>{{ $inquiry->name }}</strong><br><span style="color:var(--admin-muted);font-size:.78rem">{{ $inquiry->email }}</span></td>
                        <td>{{ $inquiry->event_type ?: 'General enquiry' }}</td>
                        <td>{{ $inquiry->created_at->diffForHumans() }}</td>
                        <td>{!! table_cell($inquiry, ['key' => 'status', 'format' => 'status']) !!}</td>
                        <td><a href="{{ route('admin.inquiries.show', $inquiry->id) }}" class="btn btn-secondary btn-sm">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--admin-muted)">No enquiries yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
