@extends('layouts.app')

@section('title', 'Event planning blog | '.setting('site_name'))
@section('description', 'Wedding checklists, decor ideas and celebration planning guides from the Eventora team.')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Planning ideas & guides</h1>
        <p>Practical checklists, inspiration and expert tips for celebrations across India.</p>
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Blog</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="GET" action="{{ route('blog.index') }}" class="search-form" style="margin-bottom:24px">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search articles">
            <button class="btn btn-primary">Search</button>
        </form>

        @if($posts->count())
            <div class="post-grid">
                @foreach($posts as $post)
                    <article class="post-card">
                        <a href="{{ route('blog.show', $post->slug) }}"><img src="{{ image_url($post->image, 'images/hero-wedding.jpg') }}" alt="{{ $post->title }}" loading="lazy"></a>
                        <div class="post-card-body">
                            <small>{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</small>
                            <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                            <p>{{ $post->excerpt }}</p>
                            <a href="{{ route('blog.show', $post->slug) }}" class="text-link">Read article →</a>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $posts->links() }}
        @else
            <div class="empty-state"><h3>No articles yet</h3><p>Published articles will appear here.</p></div>
        @endif
    </div>
</section>
@endsection
