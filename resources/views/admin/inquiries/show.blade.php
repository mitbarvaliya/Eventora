@extends('layouts.admin')

@section('title', $title)
@section('heading', 'Enquiry details')

@section('content')
<div class="page-head">
    <div><h1>{{ $inquiry->reference }}</h1><p>Received {{ $inquiry->created_at->format('d M Y, h:i A') }}</p></div>
    <a href="{{ route('admin.inquiries.index') }}" class="btn btn-secondary">← Back to enquiries</a>
</div>

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<div class="card">
    <div class="card-head"><h3>Client details</h3>{!! table_cell($inquiry, ['key' => 'status', 'format' => 'status']) !!}</div>
    <div class="detail-list">
        <div class="detail-item"><span>Name</span><strong>{{ $inquiry->name }}</strong></div>
        <div class="detail-item"><span>Email</span><strong><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></strong></div>
        <div class="detail-item"><span>Phone</span><strong><a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a></strong></div>
        <div class="detail-item"><span>City</span><strong>{{ $inquiry->city ?: '—' }}</strong></div>
        <div class="detail-item"><span>Event type</span><strong>{{ $inquiry->event_type ?: 'General enquiry' }}</strong></div>
        <div class="detail-item"><span>Related event</span><strong>{{ $inquiry->event?->title ?: '—' }}</strong></div>
        <div class="detail-item"><span>Event date</span><strong>{{ pretty_date($inquiry->event_date) }}</strong></div>
        <div class="detail-item"><span>Guests</span><strong>{{ $inquiry->guests ?: '—' }}</strong></div>
    </div>
    <div style="border-top:1px solid var(--admin-line);padding-top:18px">
        <h4>Message</h4>
        <p style="color:var(--admin-muted)">{{ $inquiry->message ?: 'No message provided.' }}</p>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Update enquiry</h3></div>
    <form method="POST" action="{{ route('admin.inquiries.update', $inquiry->id) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    @foreach(\App\Models\Inquiry::$statuses as $status)
                        <option value="{{ $status }}" {{ $inquiry->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group full">
                <label for="admin_note">Internal note</label>
                <textarea id="admin_note" name="admin_note" rows="4">{{ $inquiry->admin_note }}</textarea>
                <div class="form-help">Only admin users can see this note.</div>
            </div>
        </div>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Save update</button></div>
    </form>
</div>
@endsection
