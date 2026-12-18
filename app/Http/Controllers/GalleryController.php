<?php

namespace App\Http\Controllers;

use App\Models\EventGallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = EventGallery::where('is_approved', true)
            ->whereHas('event', fn ($builder) => $builder->where('is_active', true))
            ->with('event.category');

        if ($request->filled('tag')) {
            $tag = strtolower($request->string('tag')->toString());
            $query->where(function ($builder) use ($tag) {
                foreach (['decor', 'wedding', 'birthday', 'corporate', 'catering', 'venue'] as $knownTag) {
                    if ($tag === $knownTag) {
                        $builder->orWhereJsonContains('tags', $knownTag);
                    }
                }
            });
        }

        $photos = $query->orderBy('event_id')->orderBy('sort_order')->get()
            ->unique('image')
            ->groupBy('event_id');

        $tags = EventGallery::where('is_approved', true)
            ->get()
            ->flatMap(fn ($photo) => $photo->tags ?? [])
            ->unique()
            ->values();

        return view('gallery', compact('photos', 'tags'));
    }
}
