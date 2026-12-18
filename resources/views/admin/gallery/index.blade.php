@extends('layouts.admin')

@section('title', 'Media manager')
@section('heading', 'Media manager')

@section('content')
<div class="page-head">
    <div><h1>Media manager</h1><p>Bulk upload, tag, approve and organise photos for each celebration.</p></div>
    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Manage events</a>
</div>

<div class="card">
    <div class="card-head"><h3>Events</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Event</th><th>City</th><th>Photos</th><th>Approved</th><th>Pending</th><th></th></tr></thead>
            <tbody>
                @forelse($events as $event)
                    <tr>
                        <td><strong>{{ $event->title }}</strong></td>
                        <td>{{ $event->city }}</td>
                        <td>{{ $event->galleries_count }}</td>
                        <td><span class="badge badge-success">{{ $event->approved_count }}</span></td>
                        <td><span class="badge {{ $event->pending_count ? 'badge-contacted' : 'badge-muted' }}">{{ $event->pending_count }}</span></td>
                        <td style="text-align:right"><a href="{{ route('admin.gallery.manage', $event) }}" class="btn btn-primary btn-sm">Manage photos</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--admin-muted)">Create an event first, then add photos to it.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
