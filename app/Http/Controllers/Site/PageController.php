<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $slug): View
    {
        return view(sector()->view('page'), [
            'page' => Page::query()->published()->whereSlug($slug)->firstOrFail(),
        ]);
    }
}
