@extends('layouts.app')

@section('title', 'Customer reviews | '.setting('site_name'))
@section('description', 'Read verified reviews from celebrations planned by Eventora.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Stories from our clients</h1>
        <p>Reviews are published only after our team checks and approves them.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Reviews</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="review-grid">
            @forelse($reviews as $review)
                <article class="card review-card">
                    <div class="stars">@for($i = 1; $i <= 5; $i++)<span class="{{ $i <= $review->rating ? 'filled' : '' }}">★</span>@endfor</div>
                    <h3>{{ $review->title ?: 'A wonderful celebration' }}</h3>
                    <p>{{ $review->message }}</p>
                    <div class="review-meta"><strong>{{ $review->name }}</strong>@if($review->is_verified)<span class="badge badge-success">Verified</span>@endif</div>
                </article>
            @empty
                <div class="empty-state"><h3>No reviews yet</h3><p>Approved reviews will appear here.</p></div>
            @endforelse
        </div>
        {{ $reviews->links() }}

        <div class="card" style="margin-top:36px">
            <div class="card-head"><h3>Share your experience</h3><p>Submit a review for moderation.</p></div>
            <form method="POST" action="{{ route('reviews.store') }}" class="form-grid">
                @csrf
                <div class="field"><label for="review_name">Your name</label><input id="review_name" name="name" value="{{ old('name') }}" required></div>
                <div class="field"><label for="review_email">Email</label><input id="review_email" type="email" name="email" value="{{ old('email') }}" required></div>
                <div class="field"><label for="review_rating">Rating</label><select id="review_rating" name="rating"><option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option></select></div>
                <div class="field"><label for="review_title">Title</label><input id="review_title" name="title" value="{{ old('title') }}"></div>
                <div class="field" style="grid-column:1/-1"><label for="review_message">Your review</label><textarea id="review_message" name="message" rows="4" required>{{ old('message') }}</textarea></div>
                <div><button class="btn btn-primary">Submit review</button></div>
            </form>
        </div>
    </div>
</section>
@endsection
