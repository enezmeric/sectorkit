# SectorKit

> <?= $text['description'] ?>


- Source code: <?= $repo ?>

- Instructions for coding assistants: <?= $repo ?>/blob/main/AGENTS.md
- Licence: MIT
- Needs: PHP 8.3, Composer. SQLite by default.

## Ready websites

<?php foreach ($text['packs'] as $key => $pack) { ?>
- [<?= $pack['title'] ?>](<?= "{$site}/{$pack['slug']}/" ?>): <?= $pack['lead'] ?> Demo: <?= "{$site}/demo/{$key}/en/" ?>

<?php } ?>

## Questions

<?php foreach ($text['faq'] as [$question, $answer]) { ?>
### <?= $question ?>


<?= $answer ?>


<?php } ?>
