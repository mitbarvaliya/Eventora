@extends('layouts.app')

@section('title', 'About Us | '.setting('site_name'))
@section('description', 'Learn about Eventora, a trusted Indian event management company for weddings, parties and corporate celebrations.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>About Eventora</h1>
        <p>The team behind some of India's most joyful celebrations.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>About</span></div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="split-image">
            <img src="{{ image_url(setting('about_image')) }}" alt="Our team celebrating with clients" loading="lazy">
            <div class="experience-chip"><strong>{{ setting('stat_experience', '12+') }}</strong><span>Years of celebrating</span></div>
        </div>
        <div>
            <span class="eyebrow">Our story</span>
            <h2>{{ setting('about_title', 'We turn moments into memories') }}</h2>
            <p style="color:var(--muted)">{{ setting('about_text') }}</p>
            <p style="color:var(--muted)">What started as a small team helping friends plan weddings has grown into a full-service event company serving families and businesses across India. The heart of our work has never changed: listen carefully, plan honestly and make every guest feel celebrated.</p>
            <a href="{{ route('contact') }}" class="btn btn-primary">Talk to our team</a>
        </div>
    </div>
</section>

<section class="section section-tint">
    <div class="container">
        <div class="section-head"><span class="eyebrow">What we believe</span><h2>Values that guide every event</h2></div>
        <div class="steps">
            <div class="step"><h4>Clarity first</h4><p>Clear proposals, honest budgets and no hidden costs at any stage.</p></div>
            <div class="step"><h4>Creativity with purpose</h4><p>Beautiful design that always serves the moment and the people in it.</p></div>
            <div class="step"><h4>Reliable execution</h4><p>Checked timelines, trusted vendors and a team that arrives early.</p></div>
            <div class="step"><h4>Respect for every celebration</h4><p>Every tradition, budget and family dynamic is treated with care.</p></div>
        </div>
    </div>
</section>

<section class="stats-band">
    <div class="container stats-grid">
        <div><strong>{{ setting('stat_events', '1200+') }}</strong><span>Events delivered</span></div>
        <div><strong>{{ setting('stat_clients', '980+') }}</strong><span>Happy clients</span></div>
        <div><strong>{{ setting('stat_cities', '24') }}</strong><span>Cities covered</span></div>
        <div><strong>50+</strong><span>Trusted vendors</span></div>
    </div>
</section>
@endsection
