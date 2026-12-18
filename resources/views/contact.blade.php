@extends('layouts.app')

@section('title', 'Contact Us | '.setting('site_name'))
@section('description', 'Contact Eventora to plan your wedding, birthday party, corporate event or festival anywhere in India.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Let's plan your celebration</h1>
        <p>Tell us what you are imagining. We will take it from there.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Contact</span></div>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-form">
            <h2>Send us an enquiry</h2>
            <p style="color:var(--muted);margin-bottom:24px">Our event planners reply within 24 hours. No obligation, just ideas.</p>
            <form action="{{ route('inquiries.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="field"><label for="name">Your name <span>*</span></label><input id="name" name="name" value="{{ old('name') }}" required></div>
                    <div class="field"><label for="phone">Phone <span>*</span></label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="email">Email <span>*</span></label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
                    <div class="field"><label for="city">City</label><input id="city" name="city" value="{{ old('city') }}" placeholder="e.g. Mumbai"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="event_type">Type of event</label>
                        <select id="event_type" name="event_type">
                            <option value="">Select an event type</option>
                            @foreach(\App\Models\Category::active()->orderBy('sort_order')->get() as $category)
                                <option value="{{ $category->name }}" {{ old('event_type') === $category->name || request('package') === $category->name ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                            @if(request('package'))<option value="{{ request('package') }}" selected>{{ request('package') }}</option>@endif
                        </select>
                    </div>
                    <div class="field"><label for="event_date">Event date</label><input id="event_date" type="date" name="event_date" value="{{ old('event_date') }}"></div>
                </div>
                <div class="field"><label for="guests">Expected guests</label><input id="guests" type="number" min="1" name="guests" value="{{ old('guests') }}"></div>
                <div class="field"><label for="message">Your plans</label><textarea id="message" name="message" rows="5" placeholder="Tell us about the venue, theme or anything special...">{{ old('message') }}</textarea></div>
                <button class="btn btn-primary" type="submit">Send enquiry</button>
            </form>
        </div>

        <div>
            <div class="contact-info">
                <div class="info-card"><div class="info-icon">01</div><div><strong>Call us</strong><p><a href="tel:{{ setting('phone') }}">{{ setting('phone') }}</a><br><a href="tel:{{ setting('alt_phone') }}">{{ setting('alt_phone') }}</a></p></div></div>
                <div class="info-card"><div class="info-icon">02</div><div><strong>Email us</strong><p><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p></div></div>
                <div class="info-card"><div class="info-icon">03</div><div><strong>Visit our office</strong><p>{{ setting('address') }}</p></div></div>
                <div class="info-card"><div class="info-icon">04</div><div><strong>Office hours</strong><p>{{ setting('office_hours') }}</p></div></div>
                <div class="info-card"><div class="info-icon">05</div><div><strong>WhatsApp</strong><p><a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" rel="noopener">Chat with a planner →</a></p></div></div>
            </div>
            <div class="map-card" style="margin-top:18px">
                <div><strong>Find us in Mumbai</strong><p style="margin:0;font-size:.85rem">{{ setting('address') }}</p></div>
            </div>
        </div>
    </div>
</section>
@endsection
