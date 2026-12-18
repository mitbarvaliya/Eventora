<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::approved()->latest()->paginate(9);

        return view('reviews.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:120',
            'message' => 'required|string|max:2000',
        ]);

        Review::create($data + ['status' => 'pending', 'is_verified' => false]);

        queue_notification('New review submitted', $data['name'].' submitted a '.$data['rating'].'-star review.', 'email', setting('email'));

        return back()->with('success', 'Thanks! Your review was submitted for moderation.');
    }
}
