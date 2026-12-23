<section class="work"><div class="wrap">
<div>
<h2><?= $e($text['install_title']) ?></h2>
<p><?= $e($text['install']) ?></p>
<pre><code>git clone <?= $repo ?>.git
cd sectorkit
composer setup
php artisan sector:use <?= $command ?> --force
php artisan serve</code></pre>
<p><?= $e($text['install_after']) ?></p>
</div>
<div>
<h2><?= $e($text['prompt_title']) ?></h2>
<p><?= $e($text['prompt']) ?></p>
<blockquote><?= $e($prompt) ?></blockquote>
</div>
</div></section>
