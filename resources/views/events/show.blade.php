@extends('layouts.app')

@section('title', $event->meta_title ?: $event->title.' | '.setting('site_name'))
@section('description', $event->meta_description ?: $event->short_description)

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>{{ $event->title }}</h1>
        <p>{{ $event->short_description }}</p>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a><span>/</span>
            <a href="{{ route('events.index') }}">Events</a><span>/</span>
            <span>{{ $event->title }}</span>
        </div>
    </div>
</section>

<div class="container">
    <div class="event-detail-head">
        <div class="detail-cover"><img src="{{ image_url($event->image) }}" alt="{{ $event->title }}"></div>
        <div class="detail-body">
            <div class="detail-tags">
                @if($event->category)<span class="tag">{{ $event->category->name }}</span>@endif
                <span class="tag">{{ $event->city }}</span>
                @if($event->is_featured)<span class="tag">Featured</span>@endif
            </div>
            <h2 style="font-size:1.6rem">{{ $event->title }}</h2>
            <div class="info-row"><strong>Date</strong><span>{{ pretty_date($event->event_date) }}{{ $event->event_time ? ' · '.$event->event_time : '' }}</span></div>
            <div class="info-row"><strong>Duration</strong><span>{{ $event->duration_days }} day{{ $event->duration_days > 1 ? 's' : '' }}</span></div>
            <div class="info-row"><strong>Venue</strong><span>{{ $event->venue ?: 'To be confirmed' }}</span></div>
            <div class="info-row"><strong>Guests</strong><span>{{ $event->guests ? number_format($event->guests).' guests' : 'Flexible' }}</span></div>
            <div class="info-row"><strong>Price</strong><span>{{ money($event->starting_price) }} onwards</span></div>
            <a href="#enquire" class="btn btn-primary" style="width:100%;margin-top:20px">Enquire about this event</a>
        </div>
    </div>
</div>

<section class="section">
    <div class="container detail-grid">
        <div>
            <span class="eyebrow">The celebration</span>
            <h2>About this event</h2>
            <p style="color:var(--muted)">{!! nl2br(e($event->description)) !!}</p>

            @if(!empty($event->highlights))
                <h3 style="margin-top:34px">What makes it special</h3>
                <ul class="check-list">
                    @foreach($event->highlights as $highlight)<li>{{ $highlight }}</li>@endforeach
                </ul>
            @endif

            @if($event->galleries->isNotEmpty())
                <h3 style="margin-top:34px">Photo gallery</h3>
                <div class="gallery-grid" style="grid-template-columns:repeat(3,1fr)">
                    @foreach($event->galleries as $photo)
                        <div class="gallery-item" data-caption="{{ $photo->caption ?: $event->title }}">
                            <img src="{{ image_url($photo->image) }}" alt="{{ $photo->caption ?: $event->title }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="booking-card" id="enquire">
            <span class="eyebrow">Get a quote</span>
            <h3>Plan an event like this</h3>
            <p style="color:var(--muted);font-size:.86rem">Share a few details and our planner will call you within 24 hours.</p>
            <form action="{{ route('inquiries.store') }}" method="POST">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <input type="hidden" name="event_type" value="{{ $event->title }}">
                <div class="field"><label for="name">Your name <span>*</span></label><input id="name" name="name" value="{{ old('name') }}" required></div>
                <div class="field"><label for="email">Email <span>*</span></label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
                <div class="field"><label for="phone">Phone <span>*</span></label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
                <div class="field"><label for="event_date">Preferred date</label><input id="event_date" type="date" name="event_date" value="{{ old('event_date') }}"></div>
                <div class="field"><label for="guests">Number of guests</label><input id="guests" type="number" name="guests" min="1" value="{{ old('guests') }}"></div>
                <div class="field"><label for="message">Tell us more</label><textarea id="message" name="message" rows="3">{{ old('message') }}</textarea></div>
                <button class="btn btn-primary" type="submit">Send my enquiry</button>
            </form>
        </aside>
    </div>
</section>

@if($related->isNotEmpty())
<section class="section section-tint">
    <div class="container">
        <div class="section-title-row">
            <div><span class="eyebrow">Keep exploring</span><h2>You may also like</h2></div>
            <a href="{{ route('events.index') }}" class="text-link">All events →</a>
        </div>
        <div class="event-grid">
            @foreach($related as $relatedEvent)@include('components.event-card', ['event' => $relatedEvent])@endforeach
        </div>
    </div>
</section>
@endif
@endsection
