<?php

/*
| Builds the project website with a clickable demo of every pack. Plain files, nothing else is needed to serve them.
|
|   php website/build.php <target folder> [public address]
*/

$target = rtrim($argv[1] ?? exit("Usage: php website/build.php <target folder> [public address]\n"), '/');
$site = rtrim($argv[2] ?? 'https://enezmeric.github.io/sectorkit', '/');
$base = dirname(__DIR__);
$repo = 'https://github.com/enezmeric/sectorkit';
$content = require __DIR__.'/content.php';
$urls = [];

if (is_dir($target) && glob("{$target}/*")) {
    exit("{$target} is not empty.\n");
}

$e = fn (?string $text) => htmlspecialchars((string) $text, ENT_QUOTES);
$put = function (string $file, string $text) use ($target) {
    @mkdir(dirname("{$target}/{$file}"), 0777, true);
    file_put_contents("{$target}/{$file}", $text);
};
$copy = function (string $from, string $to) use ($target) {
    @mkdir(dirname("{$target}/{$to}"), 0777, true);
    copy($from, "{$target}/{$to}");
};
/** Run a template from website/pages with these variables. */
$render = function (string $template, array $data) use ($site, $repo, $content, $e) {
    extract($data);
    ob_start();
    require __DIR__."/pages/{$template}.php";

    return ob_get_clean();
};

foreach ($content as $locale => $text) {
    $address = fn (string $key) => array_map(fn ($t) => "{$site}/{$t['path']}".($key === '' ? '' : $t['packs'][$key]['slug'].'/'), $content);
    $pages = ['' => ['home', $text]];
    foreach ($text['packs'] as $name => $pack) {
        $pages[$name] = ['pack', $pack];
    }

    foreach ($pages as $key => [$template, $page]) {
        $data = ['locale' => $locale, 'text' => $text, 'page' => $page, 'name' => $key, 'links' => $address($key), 'indexed' => true];
        $put(substr($data['links'][$locale], strlen($site) + 1).'index.html', $render('layout', [...$data, 'main' => $render($template, $data)]));
        $urls[] = $data['links'];
    }

    $note = array_map(fn ($t) => "{$site}/{$t['path']}{$t['note']['path']}/", $content);
    $data = ['locale' => $locale, 'text' => $text, 'page' => [...$text['note'], 'description' => $text['note']['text']], 'name' => 'note', 'links' => $note, 'indexed' => false];
    $put("{$text['path']}{$text['note']['path']}/index.html", $render('layout', [...$data, 'main' => $render('note', $data)]));
}

$missing = ['title' => 'This page does not exist', 'text' => 'It may have moved. Everything can be found from the start page.', 'back' => 'Go to the start', 'description' => ''];
$data = ['locale' => 'en', 'text' => $content['en'], 'page' => $missing, 'name' => 'note', 'links' => ['en' => "{$site}/", 'tr' => "{$site}/tr/"], 'indexed' => false];
$put('404.html', $render('layout', [...$data, 'main' => $render('note', $data)]));

foreach (glob(__DIR__.'/assets/*') as $file) {
    $copy($file, 'assets/'.basename($file));
}
foreach (glob("{$base}/docs/images/*.webp") as $file) {
    $copy($file, 'images/'.basename($file));
}
foreach (glob("{$base}/public/fonts/*") as $file) {
    $copy($file, 'fonts/'.basename($file));
}
$put('.nojekyll', '');
// Lets search engines that support indexnow.org accept notices about new pages. Public on purpose.
$put('sectorkit-pages.txt', 'sectorkit-pages');
// Proves to Google Search Console who runs the site. Must stay in place.
$put('google0e9193da17eefdd6.html', 'google-site-verification: google0e9193da17eefdd6.html');
$put('sitemap.xml', $render('sitemap', ['urls' => $urls]));
$put('llms.txt', $render('llms', ['text' => $content['en']]));

// Every demo has a database of its own, so they can be saved at the same time.
$running = [];
foreach (array_keys($content['en']['packs']) as $pack) {
    $temp = sys_get_temp_dir().'/sectorkit-demo-'.bin2hex(random_bytes(6));
    $running[$temp] = proc_open([PHP_BINARY, __DIR__.'/demo.php', $pack, "{$target}/demo/{$pack}", "{$site}/demo/{$pack}", $temp], [1 => STDOUT, 2 => STDERR], $pipes);
}
$failed = false;
foreach ($running as $temp => $process) {
    $failed = proc_close($process) !== 0 || $failed;
    exec('rm -rf '.escapeshellarg($temp));
}
exit($failed ? 1 : 0);
