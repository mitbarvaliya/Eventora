<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\EventGallery;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Slider;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)->orderBy('sort_order')->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->withCount('events')->get();
        $featuredEvents = Event::where('is_active', true)->where('is_featured', true)
            ->with('category')->orderBy('sort_order')->take(6)->get();
        $packages = Package::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();
        $gallery = EventGallery::where('is_approved', true)
            ->whereHas('event', fn ($query) => $query->where('is_active', true))
            ->with('event')->latest()->get()->unique('image')->take(8);

        return view('home', compact(
            'sliders', 'categories', 'featuredEvents', 'packages',
            'testimonials', 'faqs', 'gallery'
        ));
    }
}
