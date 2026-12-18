<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', setting('site_name', 'Eventora'))</title>
    <meta name="description" content="@yield('description', setting('site_description', 'Event management company in India'))">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:site_name" content="{{ setting('site_name', 'Eventora') }}">
    <meta property="og:title" content="@yield('title', setting('site_name', 'Eventora'))">
    <meta property="og:description" content="@yield('description', setting('site_description'))">
    <meta property="og:image" content="{{ image_url(setting('site_logo'), 'images/Eventora_Calendar_Star_Logo.png') }}">
    @yield('og')
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ image_url(setting('site_logo'), 'images/Eventora_Calendar_Star_Logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    @include('components.flash')
    <div class="topbar">
        <div class="container">
            <div class="topbar-links">
                <span>Call us: <a href="tel:{{ setting('phone') }}">{{ setting('phone') }}</a></span>
                <span><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></span>
            </div>
            <div class="topbar-social">
                <a href="{{ setting('facebook') }}" target="_blank" rel="noopener" aria-label="Facebook">f</a>
                <a href="{{ setting('instagram') }}" target="_blank" rel="noopener" aria-label="Instagram">ig</a>
                <a href="{{ setting('youtube') }}" target="_blank" rel="noopener" aria-label="YouTube">yt</a>
                <a href="{{ setting('linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn">in</a>
                <a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp">wa</a>
            </div>
        </div>
    </div>

    <header class="site-header">
        <div class="container navbar">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ image_url(setting('site_logo'), 'images/Eventora_Calendar_Star_Logo.png') }}" alt="{{ setting('site_name', 'Eventora') }} logo" class="brand-logo">
                <span class="brand-text"><strong>{{ setting('site_name', 'Eventora') }}</strong><span>{{ setting('tagline', 'Celebrate Every Moment') }}</span></span>
            </a>
            <ul class="main-menu" id="mainMenu">
                <li><a href="{{ route('home') }}" class="{{ active_nav('/') }}">Home</a></li>
                <li><a href="{{ route('events.index') }}" class="{{ active_nav('events', 'events/*') }}">Events</a></li>
                <li><a href="{{ route('services') }}" class="{{ active_nav('services') }}">Packages</a></li>
                <li><a href="{{ route('availability.index') }}" class="{{ active_nav('availability*') }}">Availability</a></li>
                <li><a href="{{ route('gallery') }}" class="{{ active_nav('gallery') }}">Gallery</a></li>
                <li><a href="{{ route('blog.index') }}" class="{{ active_nav('blog*') }}">Blog</a></li>
                <li><a href="{{ route('reviews.index') }}" class="{{ active_nav('reviews*') }}">Reviews</a></li>
                <li><a href="{{ route('about') }}" class="{{ active_nav('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}" class="{{ active_nav('contact') }}">Contact</a></li>
                @auth<li><a href="{{ route('admin.dashboard') }}">Admin</a></li>@endauth
            </ul>
            <div class="nav-actions">
                <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm">Plan My Event</a>
                <button class="menu-toggle" type="button" aria-label="Toggle menu"><span></span><span></span><span></span></button>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="brand">
                        <img src="{{ image_url(setting('site_logo'), 'images/Eventora_Calendar_Star_Logo.png') }}" alt="{{ setting('site_name', 'Eventora') }} logo" class="brand-logo">
                        <span class="brand-text"><strong>{{ setting('site_name', 'Eventora') }}</strong><span>{{ setting('tagline', 'Celebrate Every Moment') }}</span></span>
                    </a>
                    <p style="margin-top:18px">{{ setting('site_description') }}</p>
                </div>
                <div>
                    <h4>Explore</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('events.index') }}">All Events</a></li>
                        <li><a href="{{ route('services') }}">Packages</a></li>
                        <li><a href="{{ route('availability.index') }}">Availability</a></li>
                        <li><a href="{{ route('booking.create') }}">Plan My Event</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li><a href="{{ route('reviews.index') }}">Reviews</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Popular Events</h4>
                    <ul>
                        @foreach(\App\Models\Category::active()->orderBy('sort_order')->take(5)->get() as $category)
                            <li><a href="{{ route('events.index', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4>Get in touch</h4>
                    <p>{{ setting('address') }}</p>
                    <p><a href="tel:{{ setting('phone') }}">{{ setting('phone') }}</a><br><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p>
                    <p>{{ setting('office_hours') }}</p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>{{ setting('copyright') }}</span>
                <span>Made with care for celebrations across India</span>
            </div>
        </div>
    </footer>

    <button class="back-top" type="button" aria-label="Back to top">↑</button>
    <div class="chat-widget">
        <div class="chat-panel" id="chatPanel">
            <div class="chat-head"><strong>Eventora assistant</strong><button type="button" id="chatClose" aria-label="Close chat">×</button></div>
            <div class="chat-messages" id="chatMessages"><div class="chat-bubble bot">Hi! Ask me about pricing, availability, packages or how to book.</div></div>
            <form class="chat-input" id="chatForm" data-url="{{ route('chat.ask') }}">
                <input type="text" name="message" id="chatInput" placeholder="Ask a question..." autocomplete="off" required>
                <button type="submit">Send</button>
            </form>
        </div>
        <button type="button" class="chat-toggle" id="chatToggle" aria-label="Open chat">✦</button>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
