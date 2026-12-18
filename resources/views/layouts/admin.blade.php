<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | {{ setting('site_name', 'Eventora') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ image_url(setting('site_logo'), 'images/Eventora_Calendar_Star_Logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="{{ image_url(setting('site_logo'), 'images/Eventora_Calendar_Star_Logo.png') }}" alt="{{ setting('site_name', 'Eventora') }} logo" class="brand-logo">
            <span><strong>{{ setting('site_name', 'Eventora') }}</strong><span>Admin Panel</span></span>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-group">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile') || request()->routeIs('admin.password') ? 'active' : '' }}">My profile</a>

            @if(auth()->user()->hasPermission('events.manage') || auth()->user()->hasPermission('categories.manage') || auth()->user()->hasPermission('gallery.manage'))
                <div class="nav-group">Events</div>
                @if(auth()->user()->hasPermission('events.manage'))<a href="{{ route('admin.events.index') }}" class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">Events</a>@endif
                @if(auth()->user()->hasPermission('categories.manage'))<a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>@endif
                @if(auth()->user()->hasPermission('gallery.manage'))<a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">Media manager</a>@endif
            @endif

            @if(auth()->user()->hasPermission('inquiries.view') || auth()->user()->hasPermission('inquiries.manage') || auth()->user()->hasPermission('bookings.manage') || auth()->user()->hasPermission('vendors.manage') || auth()->user()->hasPermission('reviews.manage'))
                <div class="nav-group">Clients</div>
                @if(auth()->user()->hasPermission('inquiries.view') || auth()->user()->hasPermission('inquiries.manage'))<a href="{{ route('admin.inquiries.index') }}" class="{{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">Enquiries</a>@endif
                @if(auth()->user()->hasPermission('bookings.manage'))<a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*', 'admin.availability-blocks.*') ? 'active' : '' }}">Bookings & calendar</a>@endif
                @if(auth()->user()->hasPermission('vendors.manage'))<a href="{{ route('admin.vendors.index') }}" class="{{ request()->routeIs('admin.vendors.*') ? 'active' : '' }}">Vendors</a>@endif
                @if(auth()->user()->hasPermission('reviews.manage'))<a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">Reviews</a>@endif
            @endif

            @if(auth()->user()->hasPermission('sliders.manage') || auth()->user()->hasPermission('packages.manage') || auth()->user()->hasPermission('testimonials.manage') || auth()->user()->hasPermission('faqs.manage') || auth()->user()->hasPermission('blog.manage') || auth()->user()->hasPermission('settings.manage'))
                <div class="nav-group">Website content</div>
                @if(auth()->user()->hasPermission('settings.manage'))<a href="{{ route('admin.home-video.index') }}" class="{{ request()->routeIs('admin.home-video.*') ? 'active' : '' }}">Homepage video</a>@endif
                @if(auth()->user()->hasPermission('sliders.manage'))<a href="{{ route('admin.sliders.index') }}" class="{{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">Homepage banners</a>@endif
                @if(auth()->user()->hasPermission('packages.manage'))<a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">Packages</a>@endif
                @if(auth()->user()->hasPermission('testimonials.manage'))<a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">Testimonials</a>@endif
                @if(auth()->user()->hasPermission('blog.manage'))<a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">Blog posts</a>@endif
                @if(auth()->user()->hasPermission('faqs.manage'))<a href="{{ route('admin.faqs.index') }}" class="{{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">FAQs</a>@endif
            @endif

            @if(auth()->user()->hasPermission('settings.manage') || auth()->user()->hasPermission('users.manage') || auth()->user()->hasPermission('roles.manage'))
                <div class="nav-group">Administration</div>
                @if(auth()->user()->hasPermission('settings.manage'))<a href="{{ route('admin.analytics.index') }}" class="{{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">Analytics & reports</a>@endif
                @if(auth()->user()->hasPermission('settings.manage'))<a href="{{ route('admin.notifications.index') }}" class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">Notifications</a>@endif
                @if(auth()->user()->hasPermission('settings.manage'))<a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Website settings</a>@endif
                @if(auth()->user()->hasPermission('users.manage'))<a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Admin users</a>@endif
                @if(auth()->user()->hasPermission('roles.manage'))<a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Roles & permissions</a>@endif
                @if(auth()->user()->hasPermission('permissions.manage'))<a href="{{ route('admin.permissions.index') }}" class="{{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">All permissions</a>@endif
            @endif
        </nav>
        <div class="sidebar-footer">Logged in as<br><strong style="color:#fff">{{ auth()->user()->name }}</strong><br>{{ auth()->user()->roleNames() }}</div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button class="admin-sidebar-toggle" type="button" aria-label="Toggle sidebar">☰</button>
                <h1>@yield('heading', 'Dashboard')</h1>
            </div>
            <div class="admin-user">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-secondary btn-sm">View website</a>
                @if(auth()->user()->avatar)
                    <img class="admin-avatar" src="{{ image_url(auth()->user()->avatar) }}" alt="">
                @else
                    <span class="admin-avatar">{{ substr(auth()->user()->name, 0, 1) }}</span>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline-form">@csrf<button type="submit" class="btn btn-secondary btn-sm">Logout</button></form>
            </div>
        </header>
        <main class="admin-content">
            @include('components.flash')
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
