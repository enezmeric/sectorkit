<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view(sector()->view('services.index'), ['services' => Service::query()->published()->get()]);
    }

    public function show(string $slug): View
    {
        $service = Service::query()->published()->whereSlug($slug)->firstOrFail();

        return view(sector()->view('services.show'), [
            'service' => $service,
            'people' => $service->team_ids ? $service->offeredBy(TeamMember::query()->published()->get()) : collect(),
            'services' => Service::query()->published()->get(),
        ]);
    }
}
