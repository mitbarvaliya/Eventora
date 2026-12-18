<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::published();

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', '%'.$search.'%')
                    ->orWhere('excerpt', 'like', '%'.$search.'%')
                    ->orWhere('body', 'like', '%'.$search.'%');
            });
        }

        return view('blog.index', ['posts' => $query->paginate(9)->withQueryString()]);
    }

    public function show(BlogPost $post)
    {
        abort_unless($post->is_published, 404);

        $related = BlogPost::published()->whereKeyNot($post->id)->limit(3)->get();

        return view('blog.show', compact('post', 'related'));
    }
}
