<?php

/*
| Saves one sector pack as plain HTML files: the public site in every language and the admin panel, read only.
| Called by build.php. It works on a temporary database and never touches your local site.
|
|   php website/demo.php <pack> <target folder> <public address of that folder> <temporary folder>
*/

use App\Models\Appointment;
use App\Models\Message;
use App\Models\Quote;
use App\Models\QuoteQuestion;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use App\Support\Availability;
use Illuminate\Contracts\Console\Kernel as Console;
use Illuminate\Contracts\Http\Kernel as Http;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

[, $pack, $target, $root, $temp] = $argv;
$base = dirname(__DIR__);

if (is_file("{$base}/bootstrap/cache/config.php")) {
    exit("Run php artisan config:clear first, otherwise this would use your real database.\n");
}

@mkdir($temp, 0777, true);
touch("{$temp}/demo.sqlite");

foreach ([
    'APP_ENV' => 'production', 'APP_DEBUG' => 'false', 'APP_URL' => $root, 'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
    'APP_LOCALE' => 'en', 'SECTOR' => $pack, 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => "{$temp}/demo.sqlite", 'DB_URL' => '',
    'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array', 'QUEUE_CONNECTION' => 'sync', 'MAIL_MAILER' => 'array',
    'ADMIN_EMAIL' => '', 'ADMIN_PASSWORD' => '',
] as $key => $value) {
    putenv("{$key}={$value}");
    $_ENV[$key] = $_SERVER[$key] = $value;
}

require "{$base}/vendor/autoload.php";
$app = require "{$base}/bootstrap/app.php";
$app->make(Console::class)->bootstrap();
config(['sector.public' => "{$temp}/sector", 'filesystems.disks.public.root' => "{$temp}/storage"]);
Storage::forgetDisk('public');

// Next Monday morning, so that the shop is open and the week is still ahead.
Carbon::setTestNow(Carbon::parse('next monday 10:10'));

Artisan::call('sector:install', ['--no-admin' => true, '--no-interaction' => true]);
fill();

$admins = [];
foreach (['en' => 'admin', 'tr' => 'admin-tr'] as $locale => $folder) {
    $admins[$folder] = User::createAdmin('Demo', "{$folder}@example.com", bin2hex(random_bytes(16)));
    $admins[$folder]->forceFill(['locale' => $locale])->save();
}

URL::useOrigin($root);
URL::forceScheme(parse_url($root, PHP_URL_SCHEME));
$http = $app->make(Http::class);
$note = fn (string $locale) => dirname($root, 2).($locale === 'tr' ? '/tr/demo-notu/' : '/demo-note/');
$assets = [];
$pages = 0;

// "admin" is saved twice, once per language. Its links stay in the same copy.
foreach (['' => ['/en', '/tr'], 'admin' => ['/admin'], 'admin-tr' => ['/admin']] as $folder => $queue) {
    $seen = array_fill_keys($queue, true);

    while ($path = array_shift($queue)) {
        $app->forgetScopedInstances();
        Auth::forgetGuards();
        if ($folder) {
            Auth::guard()->setUser($admins[$folder]);
        }

        $response = $http->handle(Request::create($path));
        $locale = $folder ? $admins[$folder]->locale : substr($path, 1, 2);

        if ($response->isRedirect()) {
            $to = $response->headers->get('Location');
            $to = link_to(str_starts_with($to, '/') ? substr($root, 0, -strlen(parse_url($root, PHP_URL_PATH))).$to : $to, $folder);
            save($path, $folder, "<!DOCTYPE html><meta charset=\"utf-8\"><meta name=\"robots\" content=\"noindex\"><meta http-equiv=\"refresh\" content=\"0; url={$to}\"><a href=\"{$to}\">Continue</a>\n");

            continue;
        }

        if ($response->getStatusCode() !== 200) {
            fwrite(STDERR, "{$response->getStatusCode()} {$path}\n");
            exit(1);
        }

        save($path, $folder, rewrite($response->getContent(), $folder, $locale));
        $pages++;
    }
}

foreach (array_keys($assets) as $asset) {
    $source = match (true) {
        str_starts_with($asset, '/storage/') => $temp.$asset,
        str_starts_with($asset, '/sector/') => $temp.$asset,
        default => "{$base}/public{$asset}",
    };
    File::ensureDirectoryExists(dirname($target.$asset));
    File::copy($source, $target.$asset);
}
foreach (["{$base}/public/fonts" => 'fonts', "{$temp}/sector" => 'sector'] as $source => $name) {
    File::copyDirectory($source, "{$target}/{$name}");
}

echo "{$pack}: {$pages} pages\n";

/** A few made-up visitors, so that the panel has something to show. */
function fill(): void
{
    $visitors = ['Ada Örnek', 'Can Deneme', 'Mira Sample', 'Tuna Örnek', 'Leo Example', 'Naz Deneme', 'Ozan Örnek'];
    $services = sector()->booksTables() ? collect([null]) : Service::query()->orderBy('position')->get();
    $everybody = TeamMember::query()->bookable()->get();

    if (sector()->offers('quotes')) {
        ask_for_quotes($visitors, $services);
    }

    foreach (sector()->offers('appointments') ? $visitors : [] as $i => $name) {
        $service = $services[$i % $services->count()];
        $people = $service?->offeredBy($everybody) ?? $everybody;
        $member = $people[$i % $people->count()];
        $minutes = app(Availability::class)->minutesFor($service);
        $days = app(Availability::class)->upcoming($member, minutes: $minutes)->values();
        $time = $days[intdiv($i, 3)][min($i, $days[intdiv($i, 3)]->count() - 1)];

        Appointment::query()->create([
            'team_member_id' => $member->id, 'service_id' => $service?->id, 'guests' => sector()->booksTables() ? $member->seats : null, 'starts_at' => $time, 'ends_at' => $time->addMinutes($minutes),
            'name' => $name, 'phone' => "+90 555 000 00 0{$i}", 'locale' => $i % 2 ? 'en' : 'tr', 'consented_at' => now(),
            'status' => $i % 3 === 1 ? 'pending' : 'confirmed',
        ]);
    }

    Message::query()->create(['name' => 'Sam Example', 'email' => 'sam@example.com', 'body' => 'Hello, is there parking nearby?', 'locale' => 'en', 'consented_at' => now()]);
    Message::query()->create(['name' => 'Elif Örnek', 'email' => 'elif@example.com', 'body' => 'Merhaba, cumartesi günü iki kişi için yer var mı?', 'locale' => 'tr', 'consented_at' => now()]);
}

/** The pack can bring answers for its own questions in demo-quotes.php, one list per visitor. */
function ask_for_quotes(array $visitors, Collection $services): void
{
    $questions = QuoteQuestion::query()->published()->get();

    foreach (require sector()->path('demo-quotes.php') as $i => $demo) {
        Quote::query()->create([
            'service_id' => isset($demo['service']) ? $services[$demo['service']]->id : null,
            'answers' => $questions->filter(fn ($question, $n) => isset($demo['answers'][$n]))->map(fn ($question, $n) => $question->answered((string) $demo['answers'][$n]))->values()->all(),
            'name' => $visitors[$i], 'phone' => "+90 555 000 00 0{$i}", 'email' => "visitor{$i}@example.com", 'locale' => $i % 2 ? 'en' : 'tr', 'consented_at' => now(),
            'status' => $demo['status'] ?? 'new', 'price' => $demo['price'] ?? null, 'message' => $demo['message'] ?? null, 'offered_at' => isset($demo['price']) ? now() : null,
        ]);
    }
}

/** Address of a page in the copy. "?service=1&with=2" becomes a folder of its own, a chosen time is dropped. */
function link_to(string $url, string $folder = ''): string
{
    global $root;
    $parts = parse_url(substr($url, strlen($root)));
    parse_str($parts['query'] ?? '', $query);
    unset($query['time']);
    ksort($query);
    $path = rtrim($parts['path'] ?? '', '/');
    $path = $folder ? preg_replace('~^/admin(?=/|$)~', "/{$folder}", $path) : $path;

    return $root.$path.'/'.($query ? str_replace('=', '-', http_build_query($query, '', '-')).'/' : '').(isset($parts['fragment']) ? "#{$parts['fragment']}" : '');
}

function save(string $path, string $folder, string $html): void
{
    global $root, $target;
    $file = $target.substr(link_to($root.$path, $folder), strlen($root)).'index.html';
    File::ensureDirectoryExists(dirname($file));
    File::put($file, $html);
}

function rewrite(string $html, string $folder, string $locale): string
{
    global $root, $assets, $queue, $seen, $note, $pack;

    // A made-up business must not end up in search results.
    $html = preg_replace(['~<link rel="(canonical|alternate)"[^>]*>\s*~', '~<script type="application/ld\+json">.*?</script>\s*~s', '~<meta name="robots"[^>]*>\s*~'], '', $html);

    $html = preg_replace_callback('~(href|src|srcset)="([^"]*)"~', function (array $match) use ($root, $folder, $note, $locale, &$assets, &$queue, &$seen) {
        $url = html_entity_decode($match[2]);

        if (preg_match('~^(tel:|https://wa\.me)~', $url)) {
            return "{$match[1]}=\"{$note($locale)}\"";
        }
        if (! str_starts_with($url, $root)) {
            return $match[0];
        }

        $path = substr($url, strlen($root)) ?: '/en';
        $file = strtok($path, '?');

        if (pathinfo($file, PATHINFO_EXTENSION)) {
            $assets[$file] = true;

            return $match[0];
        }

        $page = parse_url($path, PHP_URL_PATH).(($query = parse_url($path, PHP_URL_QUERY)) ? "?{$query}" : '');
        $inPanel = str_starts_with($page, '/admin');
        $key = link_to($root.$page);

        if ($inPanel === (bool) $folder && ! isset($seen[$key])) {
            $seen[$key] = true;
            $queue[] = $page;
        }

        return "{$match[1]}=\"".e(link_to($url, $inPanel ? $folder : '')).'"';
    }, $html);

    // Forms lead to a note. Fields lose their names, so the browser has nothing to send.
    $html = preg_replace('~<input type="hidden"[^>]*>\s*~', '', $html);
    $html = preg_replace_callback('~<form\b[^>]*>~', fn (array $match) => '<form method="get" action="'.$note($locale).'"'.(preg_match('~ class="[^"]*"~', $match[0], $class) ? $class[0] : '').'>', $html);
    $html = preg_replace_callback('~<(input|select|textarea|button)\b[^>]*>~', fn (array $match) => str_contains($match[0], 'type="radio"') ? $match[0] : preg_replace('~ name="[^"]*"~', '', $match[0]), $html);

    $site = dirname($root, 2);
    $tr = $locale === 'tr';
    $panel = $root.'/'.($tr ? 'admin-tr' : 'admin').'/';
    $links = [
        $folder ? "{$root}/{$locale}/" : $panel => $folder ? ($tr ? 'Siteyi gör' : 'See the site') : ($tr ? 'Yönetim panelini gör' : 'See the admin panel'),
        $site.($tr ? '/tr/' : '/') => $tr ? 'Ücretsiz indir' : 'Get it free',
    ];
    $bar = '<p class="demo-bar"><span>'.($tr ? 'SectorKit demosu. Yazdıklarınız hiçbir yere gönderilmez.' : 'SectorKit demo. Nothing you type is sent.').'</span>';
    foreach ($links as $url => $text) {
        $bar .= " <a href=\"{$url}\">{$text}</a>";
    }

    $html = str_replace('</head>', "<meta name=\"robots\" content=\"noindex\">\n<link rel=\"stylesheet\" href=\"{$site}/assets/demo.css\">\n</head>", $html);

    return preg_replace('~<body[^>]*>~', '$0'."\n{$bar}</p>", $html, 1);
}
