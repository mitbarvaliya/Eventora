@extends('layouts.app')

@section('title', 'Plan Your Event | '.setting('site_name'))
@section('description', 'Customise your celebration with a live price estimate and request your date online.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Plan your event</h1>
        <p>Choose your date, guests, theme, menu and decor. Your estimate updates instantly.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Plan my event</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="POST" action="{{ route('booking.store') }}" class="card booking-form" id="bookingForm" data-availability-url="{{ route('availability.check') }}">
            @csrf

            <div class="section-title-row"><h3>Your details</h3><span class="badge badge-new">Step 1</span></div>
            <div class="form-grid">
                <div class="field"><label for="customer_name">Full name</label><input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required></div>
                <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
                <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
                <div class="field"><label for="city">City</label><input id="city" name="city" value="{{ old('city') }}"></div>
            </div>

            <div class="section-title-row" style="margin-top:30px"><h3>Event details</h3><span class="badge badge-new">Step 2</span></div>
            <div class="form-grid">
                <div class="field">
                    <label for="event_id">Event type</label>
                    <select id="event_id" name="event_id">
                        <option value="">Custom celebration</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" data-price="{{ $event->starting_price }}" @selected(old('event_id', $selectedEvent?->id) == $event->id)>{{ $event->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="package_id">Package</label>
                    <select id="package_id" name="package_id">
                        <option value="">No package yet</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->id }}" data-price="{{ $package->price }}" @selected(old('package_id') == $package->id)>{{ $package->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label for="event_date">Event date</label><input id="event_date" type="date" name="event_date" value="{{ old('event_date', $selectedDate) }}" min="{{ now()->toDateString() }}" required></div>
                <div class="field">
                    <label for="event_time">Preferred time</label>
                    <select id="event_time" name="event_time">
                        @foreach(available_slots() as $slot)
                            <option value="{{ $slot }}" @selected(old('event_time') === $slot)>{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label for="venue">Venue</label><input id="venue" name="venue" value="{{ old('venue') }}" placeholder="Hotel, banquet hall, farmhouse..." required></div>
                <div class="field"><label for="guests">Guest count</label><input id="guests" type="number" min="1" max="10000" name="guests" value="{{ old('guests', 100) }}" required></div>
            </div>

            <div class="availability-check">
                <button type="button" id="checkDate" class="btn btn-secondary btn-sm">Check availability</button>
                <span id="availabilityResult">Choose a date and venue, then check availability.</span>
            </div>

            <div class="section-title-row" style="margin-top:30px"><h3>Event customizer</h3><span class="badge badge-new">Step 3</span></div>
            <div class="form-grid">
                <div class="field">
                    <label for="theme">Theme</label>
                    <select id="theme" name="theme" class="price-option">
                        <option value="classic" data-price="0" @selected(old('theme') === 'classic')>Classic</option>
                        <option value="floral" data-price="12000" @selected(old('theme') === 'floral')>Floral</option>
                        <option value="royal" data-price="25000" @selected(old('theme') === 'royal')>Royal</option>
                        <option value="boho" data-price="9000" @selected(old('theme') === 'boho')>Boho</option>
                    </select>
                </div>
                <div class="field"><label for="color_primary">Primary colour</label><input id="color_primary" type="color" name="color_primary" value="{{ old('color_primary', '#d94f86') }}"></div>
                <div class="field"><label for="color_secondary">Secondary colour</label><input id="color_secondary" type="color" name="color_secondary" value="{{ old('color_secondary', '#fff5f8') }}"></div>
                <div class="field">
                    <label for="menu">Menu</label>
                    <select id="menu" name="menu" class="price-option">
                        <option value="standard" data-price="0" @selected(old('menu') === 'standard')>Standard</option>
                        <option value="premium" data-price="650" @selected(old('menu') === 'premium')>Premium (+₹650/guest)</option>
                        <option value="luxury" data-price="1100" @selected(old('menu') === 'luxury')>Luxury (+₹1,100/guest)</option>
                    </select>
                </div>
                <div class="field">
                    <label for="decor">Decor</label>
                    <select id="decor" name="decor" class="price-option">
                        <option value="minimal" data-price="0" @selected(old('decor') === 'minimal')>Minimal</option>
                        <option value="elegant" data-price="18000" @selected(old('decor') === 'elegant')>Elegant (+₹18,000)</option>
                        <option value="grand" data-price="40000" @selected(old('decor') === 'grand')>Grand (+₹40,000)</option>
                    </select>
                </div>
                <div class="field">
                    <label>Add-ons</label>
                    <div class="checkbox-row" style="flex-wrap:wrap">
                        @foreach(['photography' => 'Photography +₹15,000', 'entertainment' => 'Entertainment +₹20,000', 'live_band' => 'Live band +₹18,000', 'makeup' => 'Makeup +₹8,000'] as $key => $label)
                            <label><input type="checkbox" class="addon-option" name="add_ons[]" value="{{ $key }}" data-price="{{ ['photography' => 15000, 'entertainment' => 20000, 'live_band' => 18000, 'makeup' => 8000][$key] }}" @checked(in_array($key, old('add_ons', [])))> {{ $label }}</label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="field" style="margin-top:18px"><label for="notes">Anything else we should know?</label><textarea id="notes" name="notes" rows="4">{{ old('notes') }}</textarea></div>

            <div class="estimate-box">
                <span>Live estimate</span>
                <strong id="estimateDisplay">₹0</strong>
                <small>Final quote is confirmed after the Eventora team reviews your request.</small>
            </div>

            <div class="form-actions"><button type="submit" class="btn btn-primary">Submit booking request</button><a href="{{ route('events.index') }}" class="btn btn-secondary">Browse events</a></div>
        </form>
    </div>
</section>
@endsection
