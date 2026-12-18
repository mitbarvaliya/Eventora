@extends('layouts.app')

@section('title', setting('site_name', 'Eventora').' | '.setting('tagline', 'Event Management in India'))
@section('description', setting('site_description'))

@section('content')
@php
    $homeVideoSource = setting('home_video_upload') ?: setting('home_video_url');
    $homeVideoSrc = video_embed_url($homeVideoSource);
    $homeVideoPoster = setting('home_video_poster') ? image_url(setting('home_video_poster')) : '';
    $showHeroVideo = setting('home_video_enabled', '1') === '1' && $homeVideoSrc !== '' && ! is_embed_video($homeVideoSrc);
@endphp
<section class="hero {{ $showHeroVideo ? 'hero-with-video' : '' }}">
    @if($showHeroVideo)
        <video class="hero-video" autoplay muted loop playsinline aria-hidden="true">
            <source src="{{ $homeVideoSrc }}" type="video/mp4">
        </video>
        <div class="hero-video-overlay"></div>
    @endif
    <div class="hero-inner">
        <div class="container">
            <div class="hero-content">
                <span class="eyebrow">India's Celebration Experts</span>
                <h1>{{ setting('hero_title', 'Your Celebration,') }} <span>{{ setting('hero_highlight', 'Beautifully Planned') }}</span></h1>
                <p>{{ setting('hero_subtitle') }}</p>
                <div class="hero-buttons">
                    <a href="{{ setting('primary_link', route('events.index')) }}" class="btn btn-gold">{{ setting('primary_button', 'Explore Events') }}</a>
                    <a href="{{ setting('secondary_link', route('contact')) }}" class="btn btn-outline">{{ setting('secondary_button', 'Plan My Event') }}</a>
                </div>
                <div class="hero-stats">
                    <div><strong>{{ setting('stat_experience', '12+') }}</strong><span>Years experience</span></div>
                    <div><strong>{{ setting('stat_events', '1200+') }}</strong><span>Events completed</span></div>
                    <div><strong>{{ setting('stat_clients', '980+') }}</strong><span>Happy families</span></div>
                    <div><strong>{{ setting('stat_cities', '24') }}</strong><span>Cities in India</span></div>
                </div>
            </div>
        </div>
    </div>
</section>


@if(setting('home_video_enabled', '1') === '1' && $homeVideoSrc !== '')
<section class="section home-video-section">
    <div class="container home-video-grid">
        <div class="home-video-frame">
            @if(is_embed_video($homeVideoSrc))
                <iframe src="{{ $homeVideoSrc }}" title="{{ setting('home_video_title', 'Eventora celebration video') }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            @else
                <video controls playsinline preload="metadata" poster="{{ $homeVideoPoster }}">
                    <source src="{{ $homeVideoSrc }}" type="video/mp4">
                    Your browser does not support HTML5 video.
                </video>
            @endif
        </div>
        <div class="home-video-copy">
            <span class="eyebrow">Watch the magic</span>
            <h2>{{ setting('home_video_title', 'Celebrations, beautifully planned') }}</h2>
            <p>{{ setting('home_video_description') }}</p>
            @if(setting('home_video_credit'))<small class="video-credit">{{ setting('home_video_credit') }}</small>@endif
            <a href="{{ route('gallery') }}" class="btn btn-light-outline">See more celebrations</a>
        </div>
    </div>
</section>
@endif

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">What we celebrate</span>
            <h2>Every occasion, beautifully done</h2>
            <p>From traditional weddings to modern corporate gatherings, we bring the same care and creativity to every celebration.</p>
        </div>
        <div class="category-grid">
            @foreach($categories as $category)
                <article class="category-card">
                    <img src="{{ image_url($category->image) }}" alt="{{ $category->name }}" loading="lazy">
                    <span class="category-count">{{ $category->events_count }} events</span>
                    <div class="category-card-body">
                        <h3>{{ $category->name }}</h3>
                        <p>{{ $category->short_description }}</p>
                        <a href="{{ route('events.index', ['category' => $category->slug]) }}">Explore events →</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="text-center" style="margin-top:34px"><a href="{{ route('events.index') }}" class="btn btn-light-outline">View all events</a></div>
    </div>
</section>

@if($featuredEvents->isNotEmpty())
<section class="section section-tint">
    <div class="container">
        <div class="section-title-row">
            <div>
                <span class="eyebrow">Handpicked for you</span>
                <h2>Featured celebrations</h2>
            </div>
            <a href="{{ route('events.index') }}" class="text-link">See all events →</a>
        </div>
        <div class="event-grid">
            @foreach($featuredEvents as $event)
                @include('components.event-card', ['event' => $event])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="stats-band">
    <div class="container stats-grid">
        <div><strong>{{ setting('stat_experience', '12+') }}</strong><span>Years of experience</span></div>
        <div><strong>{{ setting('stat_events', '1200+') }}</strong><span>Celebrations delivered</span></div>
        <div><strong>{{ setting('stat_clients', '980+') }}</strong><span>Smiling clients</span></div>
        <div><strong>{{ setting('stat_cities', '24') }}</strong><span>Indian cities covered</span></div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="split-image">
            <img src="{{ image_url(setting('about_image')) }}" alt="Eventora team at work" loading="lazy">
            <div class="experience-chip"><strong>12+</strong><span>Years of celebrating</span></div>
        </div>
        <div>
            <span class="eyebrow">About Eventora</span>
            <h2>{{ setting('about_title', 'We turn moments into memories') }}</h2>
            <p style="color:var(--muted)">{{ setting('about_text') }}</p>
            <ul class="check-list">
                <li>One dedicated manager for your entire event</li>
                <li>Transparent pricing with no last-minute surprises</li>
                <li>Trusted vendor network across India</li>
                <li>On-ground support from setup to farewell</li>
            </ul>
            <a href="{{ route('about') }}" class="btn btn-primary">Know more about us</a>
        </div>
    </div>
</section>

<section class="section section-tint">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">How it works</span>
            <h2>Your event in four simple steps</h2>
            <p>A clear, stress-free process that keeps you excited about the day instead of worried about the details.</p>
        </div>
        <div class="steps">
            <div class="step"><h4>Tell us your vision</h4><p>Send an enquiry with your date, guest count and the kind of celebration you imagine.</p></div>
            <div class="step"><h4>Get a custom plan</h4><p>We share ideas, a mood board and an itemised proposal that fits your budget.</p></div>
            <div class="step"><h4>We make it happen</h4><p>Our team handles vendors, décor, timelines and every moving part behind the scenes.</p></div>
            <div class="step"><h4>Celebrate freely</h4><p>Relax with your guests while we manage the day from first light to the final goodbye.</p></div>
        </div>
    </div>
</section>

@if($packages->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Planning packages</span>
            <h2>Choose the fit that feels right</h2>
            <p>All packages can be customised. The final plan is always built around your celebration.</p>
        </div>
        <div class="package-grid">
            @foreach($packages as $package)
                <article class="package-card {{ $package->is_popular ? 'popular' : '' }}">
                    @if($package->is_popular)<span class="package-tag">Most popular</span>@endif
                    <h3>{{ $package->name }}</h3>
                    <div class="tagline">{{ $package->tagline }}</div>
                    <p>{{ $package->description }}</p>
                    <div class="package-price">{{ money($package->price) }} <small>/ onwards</small></div>
                    <ul class="check-list" style="margin-top:0;gap:8px">
                        @foreach(($package->features ?? []) as $feature)<li style="font-size:.84rem">{{ $feature }}</li>@endforeach
                    </ul>
                    <a href="{{ route('contact', ['package' => $package->name]) }}" class="btn {{ $package->is_popular ? 'btn-primary' : 'btn-light-outline' }}">Enquire now</a>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($gallery->isNotEmpty())
<section class="section section-tint">
    <div class="container">
        <div class="section-title-row">
            <div><span class="eyebrow">Moments we made</span><h2>A glimpse of our work</h2></div>
            <a href="{{ route('gallery') }}" class="text-link">View full gallery →</a>
        </div>
        <div class="gallery-grid">
            @foreach($gallery as $photo)
                <a class="gallery-item" href="{{ route('events.show', $photo->event->slug) }}" data-caption="{{ $photo->event->title }}">
                    <img src="{{ image_url($photo->image) }}" alt="{{ $photo->caption ?: $photo->event->title }}" loading="lazy">
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($testimonials->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Client stories</span>
            <h2>Loved by the people we celebrate with</h2>
        </div>
        <div class="testimonial-grid">
            @foreach($testimonials as $testimonial)
                <article class="testimonial">
                    <div class="stars">{{ str_repeat('★', $testimonial->rating) }}</div>
                    <p>{{ $testimonial->message }}</p>
                    <div class="person">
                        @if($testimonial->image)
                            <img class="person-avatar" src="{{ image_url($testimonial->image) }}" alt="{{ $testimonial->name }}">
                        @else
                            <span class="person-avatar">{{ substr($testimonial->name, 0, 1) }}</span>
                        @endif
                        <div><strong>{{ $testimonial->name }}</strong><span>{{ $testimonial->designation }}{{ $testimonial->city ? ' · '.$testimonial->city : '' }}</span></div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($faqs->isNotEmpty())
<section class="section section-tint">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Good to know</span>
            <h2>Frequently asked questions</h2>
        </div>
        <div class="faq-list">
            @foreach($faqs as $faq)
                <details class="faq-item" {{ $loop->first ? 'open' : '' }}>
                    <summary>{{ $faq->question }}</summary>
                    <p>{{ $faq->answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="cta-band">
    <div class="container">
        <h2>{{ setting('cta_title', 'Let us plan something unforgettable') }}</h2>
        <p>{{ setting('cta_text') }}</p>
        <a href="{{ route('contact') }}" class="btn btn-gold">Start planning with us</a>
    </div>
</section>
@endsection
