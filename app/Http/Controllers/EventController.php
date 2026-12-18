<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::where('is_active', true)->with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($builder) => $builder->where('slug', $request->string('category')));
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%'.$request->string('city').'%');
        }

        if ($request->filled('search')) {
            $term = '%'.$request->string('search').'%';
            $query->where(function ($builder) use ($term) {
                $builder->where('title', 'like', $term)
                    ->orWhere('short_description', 'like', $term)
                    ->orWhere('venue', 'like', $term);
            });
        }

        if ($request->filled('month')) {
            $query->whereMonth('event_date', (int) $request->integer('month'));
        }

        $events = $query->orderBy('event_date')->paginate(9)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $cities = Event::where('is_active', true)->pluck('city')
            ->map(fn ($city) => trim(explode(',', $city)[0]))->unique()->sort()->values();

        return view('events.index', compact('events', 'categories', 'cities'));
    }

    public function show(Event $event)
    {
        abort_unless($event->is_active, 404);

        $event->load(['category', 'galleries']);

        $related = Event::where('is_active', true)
            ->where('id', '!=', $event->id)
            ->when($event->category_id, fn ($query) => $query->where('category_id', $event->category_id))
            ->with('category')
            ->orderBy('event_date')
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $fallback = Event::where('is_active', true)->where('id', '!=', $event->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->with('category')->inRandomOrder()->take(3 - $related->count())->get();
            $related = $related->concat($fallback);
        }

        return view('events.show', compact('event', 'related'));
    }
}
