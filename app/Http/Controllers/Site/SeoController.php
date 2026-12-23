<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\Locales;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $entries = collect(['home', 'services.index', 'team.index', 'posts.index', 'contact'])
            ->when(sector()->has('appointments'), fn ($names) => $names->push('appointment'))
            ->when(sector()->has('quotes'), fn ($names) => $names->push('quote'))
            ->map(fn (string $name) => ['urls' => $this->urls($name), 'updated' => null]);

        foreach (['services.show' => Service::class, 'team.show' => TeamMember::class, 'posts.show' => Post::class, 'pages.show' => Page::class] as $name => $model) {
            foreach ($model::query()->published()->get() as $record) {
                $entries->push([
                    'urls' => $this->urls($name, fn (string $locale) => $record->t('slug', $locale)),
                    'updated' => $record->updated_at,
                ]);
            }
        }

        return response()->view('site.sitemap', ['entries' => $entries])->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        return response(implode("\n", ['User-agent: *', 'Disallow: /admin', '', 'Sitemap: '.route('sitemap'), '']))
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /** Plain summary of the site for AI assistants, see llmstxt.org. */
    public function llms(): Response
    {
        app()->setLocale(in_array(Locales::default(), Locales::visible(), true) ? Locales::default() : Locales::visible()[0]);

        return response()->view('site.llms', [
            'services' => Service::query()->published()->get(),
            'team' => TeamMember::query()->published()->get(),
            'faqs' => Faq::query()->published()->get(),
        ])->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function urls(string $name, ?callable $slug = null): array
    {
        return collect(Locales::visible())
            ->mapWithKeys(fn (string $locale) => [$locale => lroute($name, $slug ? $slug($locale) : [], $locale)])
            ->all();
    }
}
