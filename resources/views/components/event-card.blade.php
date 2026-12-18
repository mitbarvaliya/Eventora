<article class="event-card">
    <div class="event-image">
        <img src="{{ image_url($event->image) }}" alt="{{ $event->title }}" loading="lazy">
        @if($event->is_featured)<span class="event-badge">Featured</span>@endif
    </div>
    <div class="event-body">
        <div class="event-meta">
            @if($event->category)<span><b>{{ $event->category->name }}</b></span>@endif
            <span>{{ $event->city }}</span>
            <span>{{ pretty_date($event->event_date) }}</span>
        </div>
        <h3><a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a></h3>
        <p>{{ $event->short_description }}</p>
        <div class="event-foot">
            <div class="event-price">{{ money($event->starting_price) }}<small>starting price</small></div>
            <a href="{{ route('events.show', $event->slug) }}" class="text-link">View details →</a>
        </div>
    </div>
</article>
