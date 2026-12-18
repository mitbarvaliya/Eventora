@extends('layouts.admin')

@section('title', 'Bookings')
@section('heading', 'Bookings')

@section('content')
<div class="page-head">
    <div><h1>Bookings</h1><p>Manage dates, payments, approvals and client portal access.</p></div>
    <div class="actions">
        <a href="{{ route('admin.bookings.calendar') }}" class="btn btn-secondary">Availability calendar</a>
        <a href="{{ route('admin.availability-blocks.index') }}" class="btn btn-secondary">Blocks</a>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="search-form">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Reference, customer, email or phone">
        <select name="status">
            <option value="">All statuses</option>
            @foreach($statuses as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach
        </select>
        <button class="btn btn-primary">Search</button>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Reference</th><th>Customer</th><th>Date</th><th>Venue</th><th>Guests</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->reference }}</strong></td>
                        <td>{{ $booking->customer_name }}<br><small>{{ $booking->email }}</small></td>
                        <td>{{ pretty_date($booking->event_date) }}</td>
                        <td>{{ $booking->venue }}</td>
                        <td>{{ $booking->guests }}</td>
                        <td>{{ money($booking->total_price) }}</td>
                        <td><span class="badge {{ $booking->payment_status === 'paid' ? 'badge-success' : 'badge-contacted' }}">{{ ucfirst($booking->payment_status) }}</span></td>
                        <td><span class="badge {{ $booking->status === 'cancelled' ? 'badge-cancelled' : ($booking->status === 'approved' ? 'badge-success' : 'badge-muted') }}">{{ ucfirst($booking->status) }}</span></td>
                        <td class="actions"><a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-primary btn-sm">Manage</a><a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-secondary btn-sm">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;padding:30px;color:var(--admin-muted)">No bookings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $bookings->links() }}
</div>
@endsection
