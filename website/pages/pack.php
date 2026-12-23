<section class="opening"><div class="wrap pack-top">
<div>
<h1><?= $e($page['title']) ?></h1>
<p class="lead"><?= $e($page['lead']) ?></p>
<p class="actions"><a class="button" href="<?= "{$site}/demo/{$name}/{$locale}/" ?>"><?= $e($text['try']) ?></a> <a href="<?= "{$site}/demo/{$name}/".($locale === 'tr' ? 'admin-tr' : 'admin').'/' ?>"><?= $e($text['panel']) ?></a></p>
</div>
<div class="shop is-<?= $name ?>">
<p class="sign"><?= $e($page['sign']) ?></p>
<div class="awning"></div>
<a class="window" href="<?= "{$site}/demo/{$name}/{$locale}/" ?>"><img src="<?= "{$site}/images/{$page['image']}" ?>" alt="<?= $e($page['alt']) ?>" width="1440" height="900"></a>
</div>
</div></section>

<section class="wrap block facts">
<h2><?= $e($text['inside_title']) ?></h2>
<dl>
<?php foreach ($page['facts'] as [$title, $body]) { ?>
<div><dt><?= $e($title) ?></dt><dd><?= $e($body) ?></dd></div>
<?php } ?>
</dl>
</section>

<?php $prompt = $page['prompt'];
$command = $name;
require __DIR__.'/install.php'; ?>

<section class="wrap block narrow">
<h2><?= $e($text['faq_title']) ?></h2>
<?php foreach ([...$page['faq'], ...array_slice($text['faq'], 0, 2)] as [$question, $answer]) { ?>
<h3><?= $e($question) ?></h3>
<p><?= $e($answer) ?></p>
<?php } ?>
<h2 class="others"><?= $e($text['others']) ?></h2>
<ul>
<?php foreach ($text['packs'] as $key => $pack) {
    if ($key !== $name) { ?>
<li><a href="<?= "{$site}/{$text['path']}{$pack['slug']}/" ?>"><?= $e($pack['title']) ?></a></li>
<?php }
    } ?>
<li><a href="<?= $repo ?>/issues?q=is%3Aissue+is%3Aopen+label%3A%22sector+pack%22"><?= $e($text['empty']['link']) ?></a></li>
</ul>
</section>
