<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view(sector()->view('services.index'), ['services' => Service::query()->published()->get()]);
    }

    public function show(string $slug): View
    {
        return view(sector()->view('services.show'), [
            'service' => Service::query()->published()->whereSlug($slug)->firstOrFail(),
            'services' => Service::query()->published()->get(),
        ]);
    }
}
