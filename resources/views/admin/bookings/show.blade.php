@extends('layouts.admin')

@section('title', 'Booking '.$booking->reference)
@section('heading', 'Booking details')

@section('content')
<div class="page-head">
    <div><h1>{{ $booking->reference }}</h1><p>{{ $booking->customer_name }} · {{ pretty_date($booking->event_date) }} · {{ $booking->venue }}</p></div>
    <div class="actions">
        <a href="{{ route('portal.show', $booking) }}" class="btn btn-secondary" target="_blank">Client portal</a>
        <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-primary">Edit booking</a>
    </div>
</div>

<div class="card">
    <div class="detail-list">
        <div class="detail-item"><span>Email</span><strong>{{ $booking->email }}</strong></div>
        <div class="detail-item"><span>Phone</span><strong>{{ $booking->phone }}</strong></div>
        <div class="detail-item"><span>Guests</span><strong>{{ $booking->guests }}</strong></div>
        <div class="detail-item"><span>Total estimate</span><strong>{{ money($booking->total_price) }}</strong></div>
        <div class="detail-item"><span>Status</span><strong>{{ ucfirst($booking->status) }}</strong></div>
        <div class="detail-item"><span>Approval</span><strong>{{ ucfirst($booking->approval_status) }}</strong></div>
        <div class="detail-item"><span>Payment</span><strong>{{ ucfirst($booking->payment_status) }}</strong></div>
        <div class="detail-item"><span>Portal token</span><strong style="font-size:.72rem">{{ $booking->portal_token }}</strong></div>
    </div>
    @if($booking->customization)
        <div class="detail-list" style="margin-top:14px">
            <div class="detail-item"><span>Theme</span><strong>{{ ucfirst($booking->customization->theme) }}</strong></div>
            <div class="detail-item"><span>Menu</span><strong>{{ ucfirst($booking->customization->menu[0] ?? 'Standard') }}</strong></div>
            <div class="detail-item"><span>Decor</span><strong>{{ ucfirst($booking->customization->decor[0] ?? 'Minimal') }}</strong></div>
            <div class="detail-item"><span>Add-ons</span><strong>{{ count($booking->customization->add_ons ?? []) }}</strong></div>
        </div>
    @endif
</div>

<div class="dashboard-grid">
    <div>
        <div class="card">
            <div class="card-head"><h3>Tasks</h3></div>
            @forelse($booking->tasks as $task)
                <div class="task-row">
                    <span class="badge {{ $task->status === 'done' ? 'badge-success' : 'badge-muted' }}">{{ ucfirst($task->status) }}</span>
                    <div><strong>{{ $task->title }}</strong><p>{{ $task->description }}</p></div>
                    <form method="POST" action="{{ route('admin.bookings.tasks.toggle', [$booking, $task]) }}">@csrf @method('PATCH')<button class="btn btn-secondary btn-sm">Toggle</button></form>
                </div>
            @empty
                <p class="form-help">No tasks yet.</p>
            @endforelse
            <form method="POST" action="{{ route('admin.bookings.tasks.store', $booking) }}" class="form-grid" style="margin-top:16px">
                @csrf
                <div class="form-group"><label for="task_title">Task title</label><input id="task_title" name="title" required></div>
                <div class="form-group"><label for="task_due">Due date</label><input id="task_due" type="date" name="due_date"></div>
                <div class="form-group full"><label for="task_description">Description</label><input id="task_description" name="description"></div>
                <div><button class="btn btn-primary btn-sm">Add task</button></div>
            </form>
        </div>

        <div class="card">
            <div class="card-head"><h3>Approvals</h3></div>
            @forelse($booking->approvals as $approval)
                <div class="approval-row">
                    <div><strong>{{ $approval->title }}</strong><p>{{ $approval->description }}</p></div>
                    @if($approval->status === 'pending')
                        <form method="POST" action="{{ route('admin.bookings.approvals.decide', [$booking, $approval]) }}" class="inline-form">
                            @csrf
                            <button class="btn btn-success btn-sm" name="status" value="approved">Approve</button>
                            <button class="btn btn-danger btn-sm" name="status" value="rejected">Reject</button>
                        </form>
                    @else
                        <span class="badge {{ $approval->status === 'approved' ? 'badge-success' : 'badge-cancelled' }}">{{ ucfirst($approval->status) }}</span>
                    @endif
                </div>
            @empty
                <p class="form-help">No approvals yet.</p>
            @endforelse
        </div>

        <div class="card">
            <div class="card-head"><h3>Messages</h3></div>
            <div class="message-list">
                @forelse($booking->messages as $message)
                    <div class="message {{ $message->is_admin ? 'from-admin' : '' }}"><strong>{{ $message->sender_name }}</strong><p>{{ $message->message }}</p><small>{{ $message->created_at->format('d M, h:i A') }}</small></div>
                @empty
                    <p class="form-help">No messages yet.</p>
                @endforelse
            </div>
            <form method="POST" action="{{ route('admin.bookings.messages.store', $booking) }}" class="portal-form">
                @csrf
                <div class="field"><label for="admin_message">Reply to customer</label><textarea id="admin_message" name="message" rows="3" required></textarea></div>
                <button class="btn btn-primary btn-sm">Send message</button>
            </form>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-head"><h3>Vendor assignments</h3></div>
            @forelse($booking->assignments as $assignment)
                <div class="task-row">
                    <div><strong>{{ $assignment->vendor->name }}</strong><p>{{ $assignment->role ?: $assignment->vendor->type }} · {{ ucfirst($assignment->status) }}</p></div>
                    <form method="POST" action="{{ route('admin.bookings.vendors.destroy', [$booking, $assignment]) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Remove</button></form>
                </div>
            @empty
                <p class="form-help">No vendors assigned.</p>
            @endforelse
            <form method="POST" action="{{ route('admin.bookings.vendors.store', $booking) }}" class="form-grid" style="margin-top:16px">
                @csrf
                <div class="form-group full"><label for="vendor_id">Vendor</label><select id="vendor_id" name="vendor_id" required><option value="">Select vendor</option>@foreach($vendors as $vendor)<option value="{{ $vendor->id }}">{{ $vendor->name }} ({{ ucfirst($vendor->type) }})</option>@endforeach</select></div>
                <div class="form-group"><label for="role">Role</label><input id="role" name="role" placeholder="e.g. Decorator"></div>
                <div class="form-group"><label for="assigned_date">Date</label><input id="assigned_date" type="date" name="assigned_date"></div>
                <div><button class="btn btn-primary btn-sm">Assign vendor</button></div>
            </form>
        </div>

        <div class="card">
            <div class="card-head"><h3>Documents</h3></div>
            @forelse($booking->documents as $document)
                <div class="task-row"><div><strong>{{ $document->title }}</strong><p>{{ ucfirst($document->uploaded_by) }}</p></div><a class="btn btn-secondary btn-sm" href="{{ image_url($document->file, 'images/placeholder.svg') }}" target="_blank">Open</a></div>
            @empty
                <p class="form-help">No documents uploaded.</p>
            @endforelse
        </div>

        <div class="card">
            <div class="card-head"><h3>Calendar</h3></div>
            <div class="actions">
                <a href="{{ route('portal.calendar', $booking) }}" class="btn btn-secondary btn-sm">.ics</a>
                <a href="{{ route('portal.google', $booking) }}" class="btn btn-secondary btn-sm" target="_blank">Google</a>
                <a href="{{ route('portal.outlook', $booking) }}" class="btn btn-secondary btn-sm" target="_blank">Outlook</a>
            </div>
        </div>
    </div>
</div>
@endsection
