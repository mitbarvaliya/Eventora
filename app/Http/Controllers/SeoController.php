<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Event;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = collect([
            ['url' => route('home'), 'lastmod' => now()->toDateString()],
            ['url' => route('events.index'), 'lastmod' => now()->toDateString()],
            ['url' => route('gallery'), 'lastmod' => now()->toDateString()],
            ['url' => route('about'), 'lastmod' => now()->toDateString()],
            ['url' => route('services'), 'lastmod' => now()->toDateString()],
            ['url' => route('contact'), 'lastmod' => now()->toDateString()],
            ['url' => route('availability.index'), 'lastmod' => now()->toDateString()],
            ['url' => route('blog.index'), 'lastmod' => now()->toDateString()],
            ['url' => route('reviews.index'), 'lastmod' => now()->toDateString()],
        ]);

        Event::active()->each(fn ($event) => $urls->push([
            'url' => route('events.show', $event),
            'lastmod' => $event->updated_at->toDateString(),
        ]));

        BlogPost::published()->each(fn ($post) => $urls->push([
            'url' => route('blog.show', $post),
            'lastmod' => ($post->published_at ?? $post->updated_at)->toDateString(),
        ]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $entry) {
            $xml .= '  <url><loc>'.e($entry['url']).'</loc><lastmod>'.$entry['lastmod'].'</lastmod></url>'."\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
