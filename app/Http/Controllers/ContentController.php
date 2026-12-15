<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;

class ContentController extends Controller
{
    public function blog()
    {
        return view('blog', ['posts' => Post::published()->paginate(12)]);
    }

    public function post(Post $post)
    {
        abort_unless($post->published_at && $post->published_at->isPast(), 404);

        return view('post', ['post' => $post, 'more' => Post::published()->whereKeyNot($post->id)->take(3)->get()]);
    }

    public function page(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('page', ['page' => $page]);
    }
}
