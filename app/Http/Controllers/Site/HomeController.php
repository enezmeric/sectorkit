<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\Availability;
use App\Support\HomeSections;
use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $locales = Locales::visible();
        $start = setting('start_language', 'auto');
        usort($locales, fn (string $a, string $b) => ($b === Locales::default()) <=> ($a === Locales::default()));

        return redirect()
            ->route((in_array($start, $locales, true) ? $start : $request->getPreferredLanguage($locales)).'.home')
            ->withHeaders(['Vary' => 'Accept-Language']);
    }

    public function show(Availability $availability): View
    {
        return view(sector()->view('home'), [
            'services' => Service::query()->published()->get(),
            'team' => TeamMember::query()->published()->get(),
            'posts' => Post::query()->published()->limit(3)->get(),
            'faqs' => Faq::query()->published()->get(),
            'sections' => HomeSections::visible(),
            'nextTimes' => $this->nextTimes($availability),
        ]);
    }

    /** The first open days, each time paired with a team member who is free. */
    private function nextTimes(Availability $availability, int $days = 3): array
    {
        if (! sector()->has('appointments')) {
            return [];
        }

        $result = [];

        foreach (TeamMember::query()->bookable()->get() as $member) {
            foreach ($availability->upcoming($member) as $date => $times) {
                foreach ($times as $time) {
                    $result[$date][$time->format('H:i')] ??= ['time' => $time, 'member' => $member];
                }
            }
        }

        ksort($result);

        return array_map(function (array $times) {
            ksort($times);

            return array_values($times);
        }, array_slice($result, 0, $days, true));
    }
}
