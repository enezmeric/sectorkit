<?= '<?xml version="1.0" encoding="UTF-8"?>'."\n" ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach (array_unique(array_merge(...array_map('array_values', $urls))) as $url) {
    $links = current(array_filter($urls, fn ($set) => in_array($url, $set, true))); ?>
<url><loc><?= $url ?></loc><?php foreach ($links as $code => $link) { ?><xhtml:link rel="alternate" hreflang="<?= $code ?>" href="<?= $link ?>"/><?php } ?></url>
<?php } ?>
</urlset>
