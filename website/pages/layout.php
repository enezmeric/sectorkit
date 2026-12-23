<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($page['title']) ?></title>
<?php if ($indexed) { ?>
<meta name="description" content="<?= $e($page['description']) ?>">
<link rel="canonical" href="<?= $links[$locale] ?>">
<?php foreach ($links as $code => $url) { ?>
<link rel="alternate" hreflang="<?= $code ?>" href="<?= $url ?>">
<?php } ?>
<link rel="alternate" hreflang="x-default" href="<?= $links['en'] ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="SectorKit">
<meta property="og:title" content="<?= $e($page['title']) ?>">
<meta property="og:description" content="<?= $e($page['description']) ?>">
<meta property="og:url" content="<?= $links[$locale] ?>">
<meta property="og:image" content="<?= $site ?>/assets/share-<?= $locale ?>.png">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => [
    [
        '@type' => 'SoftwareApplication', 'name' => 'SectorKit', 'description' => $page['description'], 'url' => $links[$locale],
        'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Linux, macOS, Windows', 'inLanguage' => ['en', 'tr'],
        'license' => 'https://opensource.org/license/mit', 'sameAs' => $repo, 'isAccessibleForFree' => true,
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
    ],
    ['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($item) => ['@type' => 'Question', 'name' => $item[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item[1]]], $page['faq'])],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php } else { ?>
<meta name="robots" content="noindex">
<?php } ?>
<link rel="icon" href="<?= $site ?>/assets/icon.svg" type="image/svg+xml">
<link rel="preload" href="<?= $site ?>/fonts/familjen-grotesk-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= $site ?>/assets/site.css?v=<?= substr(md5_file(__DIR__.'/../assets/site.css'), 0, 8) ?>">
</head>
<body class="is-<?= $name ?: 'home' ?>">
<header class="top wrap">
<a class="name" href="<?= "{$site}/{$text['path']}" ?>">SectorKit</a>
<nav>
<?php foreach ($links as $code => $url) {
    if ($code !== $locale) { ?>
<a href="<?= $url ?>" hreflang="<?= $code ?>" lang="<?= $code ?>"><?= $code === 'tr' ? 'Türkçe' : 'English' ?></a>
<?php }
    } ?>
<a href="<?= $repo ?>">GitHub</a>
</nav>
</header>
<main>
<?= $main ?>
</main>
<footer class="wrap foot">
<p><?= $e($text['made_up']) ?></p>
<nav>
<a href="<?= "{$site}/{$text['path']}" ?>"><?= $e($text['home']) ?></a>
<?php foreach ($text['packs'] as $pack) { ?>
<a href="<?= "{$site}/{$text['path']}{$pack['slug']}/" ?>"><?= $e($pack['title']) ?></a>
<?php } ?>
<a href="<?= $repo ?>">GitHub</a>
</nav>
</footer>
</body>
</html>
