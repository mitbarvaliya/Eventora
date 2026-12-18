<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventGallery;
use App\Services\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $events = Event::withCount([
            'galleries',
            'galleries as approved_count' => fn ($query) => $query->where('is_approved', true),
            'galleries as pending_count' => fn ($query) => $query->where('is_approved', false),
        ])->orderBy('title')->get();

        return view('admin.gallery.index', compact('events'));
    }

    public function manage(Request $request, Event $event)
    {
        $photos = $event->galleries()->orderBy('sort_order')->get();

        if ($request->filled('tag')) {
            $tag = strtolower($request->string('tag')->toString());
            $photos = $photos->filter(fn ($photo) => in_array($tag, array_map('strtolower', $photo->tags ?? [])));
        }

        if ($request->filled('approval')) {
            $photos = $photos->filter(fn ($photo) => $request->string('approval')->toString() === 'approved' ? $photo->is_approved : ! $photo->is_approved);
        }

        $tags = $event->galleries->flatMap(fn ($photo) => $photo->tags ?? [])->unique()->values();

        return view('admin.gallery.manage', compact('event', 'photos', 'tags'));
    }

    public function store(Request $request, Event $event)
    {
        $request->validate([
            'images' => 'required|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:3072',
            'caption' => 'nullable|string|max:150',
            'tags' => 'nullable|string|max:300',
            'is_approved' => 'nullable|boolean',
        ]);

        $uploader = app(ImageUploader::class);
        $tags = $this->parseTags($request->input('tags'));

        foreach ($request->file('images') as $file) {
            EventGallery::create([
                'event_id' => $event->id,
                'image' => $uploader->upload($file, 'gallery'),
                'caption' => $request->input('caption'),
                'tags' => $tags,
                'is_approved' => $request->boolean('is_approved', true),
                'sort_order' => (int) ($event->galleries()->max('sort_order') ?? 0) + 1,
            ]);
        }

        return back()->with('success', 'Photos added to the gallery.');
    }

    public function updateCaptions(Request $request, Event $event)
    {
        $request->validate([
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:150',
            'tags' => 'nullable|array',
            'tags.*' => 'nullable|string|max:300',
            'approved' => 'nullable|array',
            'approved.*' => 'nullable|boolean',
        ]);

        foreach ($event->galleries as $photo) {
            $photo->update([
                'caption' => $request->input('captions.'.$photo->id, $photo->caption),
                'tags' => $this->parseTags($request->input('tags.'.$photo->id)),
                'is_approved' => $request->has('approved.'.$photo->id) ? $request->boolean('approved.'.$photo->id) : false,
            ]);
        }

        return back()->with('success', 'Gallery details updated.');
    }

    public function destroy(Event $event, EventGallery $photo)
    {
        if ($photo->event_id !== $event->id) {
            abort(404);
        }

        if (str_starts_with($photo->image, 'uploads/')) {
            Storage::disk('public')->delete($photo->image);
        }

        $photo->delete();

        return back()->with('success', 'Photo removed.');
    }

    private function parseTags($value): array
    {
        if (is_array($value)) {
            $value = implode(',', $value);
        }

        return collect(explode(',', (string) $value))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
