<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view(sector()->view('posts.index'), ['posts' => Post::query()->published()->paginate(12)]);
    }

    public function show(string $slug): View
    {
        return view(sector()->view('posts.show'), [
            'post' => Post::query()->published()->whereSlug($slug)->firstOrFail(),
        ]);
    }
}
