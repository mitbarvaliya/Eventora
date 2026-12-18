@extends('layouts.admin')

@section('title', 'Edit booking '.$booking->reference)
@section('heading', 'Edit booking')

@section('content')
<div class="page-head">
    <div><h1>{{ $booking->reference }}</h1><p>{{ $booking->customer_name }} · {{ pretty_date($booking->event_date) }}</p></div>
    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-secondary">← Booking details</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label for="status">Booking status</label>
                <select id="status" name="status">
                    @foreach(['pending', 'approved', 'completed', 'cancelled'] as $status)<option value="{{ $status }}" @selected($booking->status === $status)>{{ ucfirst($status) }}</option>@endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="approval_status">Approval status</label>
                <select id="approval_status" name="approval_status">
                    @foreach(['pending', 'approved', 'rejected'] as $status)<option value="{{ $status }}" @selected($booking->approval_status === $status)>{{ ucfirst($status) }}</option>@endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="payment_status">Payment status</label>
                <select id="payment_status" name="payment_status">
                    @foreach(['pending', 'paid', 'refunded'] as $status)<option value="{{ $status }}" @selected($booking->payment_status === $status)>{{ ucfirst($status) }}</option>@endforeach
                </select>
            </div>
            <div class="form-group"><label for="payment_reference">Payment reference</label><input id="payment_reference" name="payment_reference" value="{{ $booking->payment_reference }}"></div>
            <div class="form-group full"><label for="notes">Admin notes</label><textarea id="notes" name="notes" rows="4">{{ $booking->notes }}</textarea></div>
        </div>
        <div class="form-actions"><button class="btn btn-primary">Save booking</button></div>
    </form>
</div>
@endsection
