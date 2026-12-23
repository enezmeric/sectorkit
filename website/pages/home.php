<section class="opening">
<div class="wrap">
<h1><?= $e($text['headline']) ?></h1>
<p class="lead"><?= $e($text['lead']) ?></p>
<p class="actions"><a class="button" href="<?= $repo ?>"><?= $e($text['get']) ?></a></p>
</div>
<ul class="street">
<?php foreach ($text['packs'] as $key => $pack) { ?>
<li class="shop is-<?= $key ?>">
<h2 class="sign"><?= $e($pack['sign']) ?></h2>
<div class="awning"></div>
<a class="window" href="<?= "{$site}/demo/{$key}/{$locale}/" ?>"><img src="<?= "{$site}/images/{$pack['image']}" ?>" alt="<?= $e($pack['alt']) ?>" width="1440" height="900"><span class="button"><?= $e($text['try']) ?></span></a>
<p class="step"><a href="<?= "{$site}/{$text['path']}{$pack['slug']}/" ?>"><?= $e($text['more']) ?></a></p>
</li>
<?php } ?>
<li class="shop is-empty">
<h2 class="sign"><?= $e($text['empty']['sign']) ?></h2>
<div class="awning"></div>
<div class="window"><div class="paper"><h3><?= $e($text['empty']['title']) ?></h3><p><?= $e($text['empty']['text']) ?></p></div></div>
<p class="step"><a href="<?= $repo ?>/issues?q=is%3Aissue+is%3Aopen+label%3A%22sector+pack%22"><?= $e($text['empty']['link']) ?></a></p>
</li>
</ul>
</section>

<section class="wrap block inside">
<div>
<h2><?= $e($text['inside_title']) ?></h2>
<dl>
<?php foreach ($text['inside'] as [$title, $body]) { ?>
<div><dt><?= $e($title) ?></dt><dd><?= $e($body) ?></dd></div>
<?php } ?>
</dl>
</div>
<figure>
<img src="<?= $site ?>/assets/panel-<?= $locale ?>.webp" alt="<?= $e($text['panel_alt']) ?>" loading="lazy" width="1440" height="900">
<figcaption><a href="<?= "{$site}/demo/barber/".($locale === 'tr' ? 'admin-tr' : 'admin').'/' ?>"><?= $e($text['panel']) ?></a></figcaption>
</figure>
</section>

<?php $prompt = $text['prompts'][0];
$command = 'barber';
require __DIR__.'/install.php'; ?>

<section class="wrap block narrow">
<h2><?= $e($text['faq_title']) ?></h2>
<?php foreach ($text['faq'] as [$question, $answer]) { ?>
<h3><?= $e($question) ?></h3>
<p><?= $e($answer) ?></p>
<?php } ?>
</section>

<section class="join"><div class="wrap">
<h2><?= $e($text['join_title']) ?></h2>
<p><?= $e($text['join']) ?></p>
<ul>
<?php foreach ($text['join_links'] as [$label, $url]) { ?>
<li><a href="<?= $url ?>"><?= $e($label) ?></a></li>
<?php } ?>
</ul>
</div></section>
