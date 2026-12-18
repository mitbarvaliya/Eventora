@extends('layouts.app')

@section('title', 'Events & Celebrations | '.setting('site_name'))
@section('description', 'Browse weddings, birthday parties, corporate events, festivals and more planned across India by Eventora.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Explore our events</h1>
        <p>Celebrations of every size, style and city - planned with heart.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Events</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="filter-bar" method="GET" action="{{ route('events.index') }}">
            <div>
                <label for="search">Search events</label>
                <input id="search" type="text" name="search" value="{{ request('search') }}" placeholder="Try wedding, birthday, Jaipur...">
            </div>
            <div>
                <label for="category">Category</label>
                <select id="category" name="category">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="city">City</label>
                <select id="city" name="city">
                    <option value="">All cities</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="month">Month</label>
                <select id="month" name="month">
                    <option value="">Any month</option>
                    @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $number => $name)
                        <option value="{{ $number + 1 }}" {{ (string) request('month') === (string) ($number + 1) ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" type="submit">Find events</button>
        </form>

        <div class="chips">
            <a href="{{ route('events.index') }}" class="chip {{ !request('category') ? 'is-active' : '' }}">All events</a>
            @foreach($categories as $category)
                <a href="{{ route('events.index', ['category' => $category->slug]) }}" class="chip {{ request('category') === $category->slug ? 'is-active' : '' }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <p style="color:var(--muted);margin-bottom:24px">Browse celebrations by category, city or month.</p>

        @if($events->isNotEmpty())
            <div class="event-grid">
                @foreach($events as $event)
                    @include('components.event-card', ['event' => $event])
                @endforeach
            </div>
            {{ $events->links() }}
        @else
            <div class="empty-state">
                <h3>No events found</h3>
                <p>Try a different category, city or search term. Our team can also plan a custom celebration for you.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary">Ask us to plan one</a>
            </div>
        @endif
    </div>
</section>
@endsection
