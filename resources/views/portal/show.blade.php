@extends('layouts.app')

@section('title', 'Client portal - '.$booking->reference.' | '.setting('site_name'))
@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Client portal</h1>
        <p>Booking <strong>{{ $booking->reference }}</strong> · {{ $booking->event?->title ?: 'Custom celebration' }}</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Client portal</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card">
            <div class="page-head">
                <div><h2>{{ $booking->customer_name }}</h2><p>{{ pretty_date($booking->event_date) }} · {{ $booking->venue }} · {{ $booking->guests }} guests</p></div>
                <div class="actions">
                    <a href="{{ route('portal.calendar', $booking) }}" class="btn btn-secondary btn-sm">.ics</a>
                    <a href="{{ route('portal.google', $booking) }}" class="btn btn-secondary btn-sm" target="_blank">Google</a>
                    <a href="{{ route('portal.outlook', $booking) }}" class="btn btn-secondary btn-sm" target="_blank">Outlook</a>
                </div>
            </div>
            <div class="detail-list">
                <div class="detail-item"><span>Status</span><strong>{{ ucfirst($booking->status) }}</strong></div>
                <div class="detail-item"><span>Approval</span><strong>{{ ucfirst($booking->approval_status) }}</strong></div>
                <div class="detail-item"><span>Payment</span><strong>{{ ucfirst($booking->payment_status) }}</strong></div>
                <div class="detail-item"><span>Estimate</span><strong>{{ money($booking->total_price) }}</strong></div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div>
                <div class="card">
                    <div class="card-head"><h3>Event timeline</h3></div>
                    <ol class="timeline">
                        <li class="done"><strong>Booking received</strong><span>{{ $booking->created_at->format('d M Y, h:i A') }}</span></li>
                        <li class="{{ $booking->status !== 'pending' ? 'done' : '' }}"><strong>Team review</strong><span>{{ $booking->status !== 'pending' ? 'Completed' : 'In progress' }}</span></li>
                        <li class="{{ $booking->approval_status === 'approved' ? 'done' : '' }}"><strong>Plan approved</strong><span>{{ ucfirst($booking->approval_status) }}</span></li>
                        <li class="{{ $booking->payment_status === 'paid' ? 'done' : '' }}"><strong>Payment</strong><span>{{ ucfirst($booking->payment_status) }}</span></li>
                        <li class="{{ $booking->status === 'completed' ? 'done' : '' }}"><strong>Event day</strong><span>{{ pretty_date($booking->event_date) }}</span></li>
                    </ol>
                </div>

                <div class="card">
                    <div class="card-head"><h3>Tasks</h3></div>
                    @forelse($booking->tasks as $task)
                        <div class="task-row">
                            <span class="badge {{ $task->status === 'done' ? 'badge-success' : 'badge-muted' }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                            <div><strong>{{ $task->title }}</strong><p>{{ $task->description }}</p></div>
                            <small>{{ $task->due_date ? pretty_date($task->due_date) : 'No due date' }}</small>
                        </div>
                    @empty
                        <p class="form-help">No tasks yet.</p>
                    @endforelse
                </div>

                <div class="card">
                    <div class="card-head"><h3>Approvals</h3></div>
                    @forelse($booking->approvals as $approval)
                        <div class="approval-row">
                            <div><strong>{{ $approval->title }}</strong><p>{{ $approval->description }}</p></div>
                            @if($approval->status === 'pending')
                                <form method="POST" action="{{ route('portal.approval', [$booking, $approval]) }}" class="inline-form approval-form">
                                    @csrf
                                    <button class="btn btn-success btn-sm" name="status" value="approved">Approve</button>
                                    <button class="btn btn-danger btn-sm" name="status" value="rejected">Reject</button>
                                </form>
                            @else
                                <span class="badge {{ $approval->status === 'approved' ? 'badge-success' : 'badge-cancelled' }}">{{ ucfirst($approval->status) }}</span>
                            @endif
                        </div>
                    @empty
                        <p class="form-help">No approvals requested yet.</p>
                    @endforelse
                </div>
            </div>

            <div>
                @if($booking->customization)
                    <div class="card">
                        <div class="card-head"><h3>Your customisation</h3></div>
                        <div class="detail-list">
                            <div class="detail-item"><span>Guests</span><strong>{{ $booking->customization->guest_count }}</strong></div>
                            <div class="detail-item"><span>Theme</span><strong>{{ ucfirst($booking->customization->theme) }}</strong></div>
                            <div class="detail-item"><span>Menu</span><strong>{{ ucfirst($booking->customization->menu[0] ?? 'Standard') }}</strong></div>
                            <div class="detail-item"><span>Decor</span><strong>{{ ucfirst($booking->customization->decor[0] ?? 'Minimal') }}</strong></div>
                        </div>
                        @if($booking->customization->colors)
                            <div class="color-swatches">
                                @foreach($booking->customization->colors as $color)
                                    <span style="background:{{ $color }}"></span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                <div class="card">
                    <div class="card-head"><h3>Photo approvals</h3></div>
                    @php($galleryPhotos = $booking->event?->galleries ?? collect())
                    @forelse($galleryPhotos->where('is_approved', true) as $photo)
                        <div class="portal-photo-row">
                            <img src="{{ image_url($photo->image) }}" alt="{{ $photo->caption ?: 'Event photo' }}">
                            <div>
                                <strong>{{ $photo->caption ?: 'Event photo' }}</strong>
                                @if($photo->client_approved)
                                    <span class="badge badge-success">Approved by you</span>
                                @else
                                    <form method="POST" action="{{ route('portal.photo.approve', [$booking, $photo]) }}">@csrf<button class="btn btn-primary btn-sm">Approve photo</button></form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="form-help">Photos will appear here once they are ready for review.</p>
                    @endforelse
                </div>

                <div class="card">
                    <div class="card-head"><h3>Vendor team</h3></div>
                    @forelse($booking->assignments as $assignment)
                        <div class="task-row"><div><strong>{{ $assignment->vendor->name }}</strong><p>{{ $assignment->role ?: $assignment->vendor->type }} · {{ ucfirst($assignment->status) }}</p></div></div>
                    @empty
                        <p class="form-help">Vendor assignments will appear here.</p>
                    @endforelse
                </div>

                <div class="card">
                    <div class="card-head"><h3>Documents</h3></div>
                    @forelse($booking->documents as $document)
                        <div class="task-row"><div><strong>{{ $document->title }}</strong><p>Uploaded by {{ ucfirst($document->uploaded_by) }}</p></div><a href="{{ image_url($document->file, 'images/placeholder.svg') }}" target="_blank" class="btn btn-secondary btn-sm">Open</a></div>
                    @empty
                        <p class="form-help">No documents yet.</p>
                    @endforelse
                    <form method="POST" action="{{ route('portal.document', $booking) }}" enctype="multipart/form-data" class="portal-form">
                        @csrf
                        <div class="field"><label for="doc_title">Document title</label><input id="doc_title" name="title" required></div>
                        <div class="field"><label for="doc_file">File</label><input id="doc_file" type="file" name="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required></div>
                        <button class="btn btn-primary btn-sm">Upload</button>
                    </form>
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
                    <form method="POST" action="{{ route('portal.message', $booking) }}" class="portal-form">
                        @csrf
                        <div class="field"><label for="sender_name">Your name</label><input id="sender_name" name="sender_name" value="{{ old('sender_name', $booking->customer_name) }}" required></div>
                        <div class="field"><label for="message">Message</label><textarea id="message" name="message" rows="3" required></textarea></div>
                        <button class="btn btn-primary btn-sm">Send message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
