@extends('layouts.app')

@section('title', 'Photo Gallery | '.setting('site_name'))
@section('description', 'A glimpse of the weddings, parties and corporate events planned by Eventora across India.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Our celebration gallery</h1>
        <p>Real moments, real smiles, real memories from events across India.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Gallery</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        @if(isset($tags) && $tags->count())
            <div class="filter-chips" style="margin-bottom:26px">
                <a href="{{ route('gallery') }}" class="chip {{ ! request('tag') ? 'active' : '' }}">All photos</a>
                @foreach($tags as $tag)
                    <a href="{{ route('gallery', ['tag' => $tag]) }}" class="chip {{ request('tag') === $tag ? 'active' : '' }}">{{ ucfirst($tag) }}</a>
                @endforeach
            </div>
        @endif

        @forelse($photos as $eventId => $eventPhotos)
            @if($eventPhotos->isNotEmpty())
                @php($event = $eventPhotos->first()->event)
                <div class="section-title-row">
                    <div><h3 style="font-size:1.5rem">{{ $event->title }}</h3><p style="color:var(--muted);margin:0">{{ $event->city }} · {{ pretty_date($event->event_date) }}</p></div>
                    <a href="{{ route('events.show', $event->slug) }}" class="text-link">View event →</a>
                </div>
                <div class="gallery-grid" style="margin-bottom:48px">
                    @foreach($eventPhotos as $photo)
                        <button type="button" class="gallery-item lightbox-trigger" data-caption="{{ $photo->caption ?: $event->title }}" data-src="{{ image_url($photo->image) }}">
                            <img src="{{ image_url($photo->image) }}" alt="{{ $photo->caption ?: $event->title }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif
        @empty
            <div class="empty-state"><h3>Gallery coming soon</h3><p>Our latest celebration photos will appear here.</p></div>
        @endforelse
    </div>
</section>

<div class="lightbox" id="lightbox" aria-hidden="true">
    <button type="button" class="lightbox-close" id="lightboxClose">×</button>
    <img id="lightboxImage" src="" alt="">
    <p id="lightboxCaption"></p>
</div>
@endsection
