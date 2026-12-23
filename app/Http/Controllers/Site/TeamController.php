<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\Availability;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        return view(sector()->view('team.index'), ['team' => TeamMember::query()->published()->get()]);
    }

    public function show(string $slug, Availability $availability): View
    {
        $member = TeamMember::query()->published()->whereSlug($slug)->firstOrFail();

        return view(sector()->view('team.show'), [
            'member' => $member,
            'services' => Service::query()->published()->get()->filter(fn (Service $service) => in_array($member->id, $service->team_ids ?? [], true)),
            'days' => $member->takes_appointments && sector()->has('appointments')
                ? $availability->upcoming($member)->take(3)
                : collect(),
        ]);
    }
}
