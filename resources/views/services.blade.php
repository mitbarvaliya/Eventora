@extends('layouts.app')

@section('title', 'Planning Packages | '.setting('site_name'))
@section('description', 'Flexible event planning packages for weddings, birthdays, corporate events and festivals across India.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Our planning packages</h1>
        <p>Start with a package, then make it completely yours.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Packages</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="package-grid">
            @forelse(\App\Models\Package::where('is_active', true)->orderBy('sort_order')->get() as $package)
                <article class="package-card {{ $package->is_popular ? 'popular' : '' }}">
                    @if($package->is_popular)<span class="package-tag">Most popular</span>@endif
                    <h3>{{ $package->name }}</h3>
                    <div class="tagline">{{ $package->tagline }}</div>
                    @if($package->image)<img src="{{ image_url($package->image) }}" alt="{{ $package->name }}" style="border-radius:10px;margin:12px 0;height:130px;width:100%;object-fit:cover">@endif
                    <p>{{ $package->description }}</p>
                    <div class="package-price">{{ money($package->price) }} <small>/ onwards</small></div>
                    <ul class="check-list" style="margin-top:0;gap:8px">
                        @foreach(($package->features ?? []) as $feature)<li style="font-size:.84rem">{{ $feature }}</li>@endforeach
                    </ul>
                    <a href="{{ route('contact', ['package' => $package->name]) }}" class="btn {{ $package->is_popular ? 'btn-primary' : 'btn-light-outline' }}">Enquire now</a>
                </article>
            @empty
                <div class="empty-state"><h3>Packages coming soon</h3><p>Our team will be happy to create a custom plan for you.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
