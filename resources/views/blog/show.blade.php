@extends('layouts.app')

@section('title', ($post->meta_title ?: $post->title).' | '.setting('site_name'))
@section('description', $post->meta_description ?: $post->excerpt)

@section('og')
<meta property="og:type" content="article">
<meta property="og:title" content="{{ $post->title }}">
<meta property="og:description" content="{{ $post->excerpt }}">
<meta property="og:image" content="{{ image_url($post->image, 'images/hero-wedding.jpg') }}">
<meta property="og:url" content="{{ url()->current() }}">
@endsection

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>{{ $post->title }}</h1>
        <p>{{ ($post->published_at ?? $post->created_at)->format('d M Y') }} · Eventora editorial</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('blog.index') }}">Blog</a><span>/</span><span>{{ Str::limit($post->title, 30) }}</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="post-layout">
            <article class="card post-body">
                @if($post->image)<img src="{{ image_url($post->image) }}" alt="{{ $post->title }}" class="post-cover">@endif
                <p class="post-excerpt">{{ $post->excerpt }}</p>
                <div class="post-content">{!! nl2br(e($post->body)) !!}</div>
            </article>

            <aside>
                <div class="card">
                    <div class="card-head"><h3>More articles</h3></div>
                    @forelse($related as $item)
                        <a class="related-post" href="{{ route('blog.show', $item->slug) }}">
                            <strong>{{ $item->title }}</strong>
                            <small>{{ $item->excerpt }}</small>
                        </a>
                    @empty
                        <p class="form-help">No other articles yet.</p>
                    @endforelse
                </div>
                <div class="card cta-card">
                    <h3>Ready to plan?</h3>
                    <p>Tell us your date and guest count for a live estimate.</p>
                    <a href="{{ route('booking.create') }}" class="btn btn-primary">Plan my event</a>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post->title,
    'description' => $post->excerpt,
    'image' => image_url($post->image, 'images/hero-wedding.jpg'),
    'datePublished' => ($post->published_at ?? $post->created_at)->toISOString(),
    'author' => ['@type' => 'Organization', 'name' => setting('site_name')],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection
