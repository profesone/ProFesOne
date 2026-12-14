<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

layout_start('Projects', 'Finished and in-progress comics by ProFesOne, with the shelf where each one is read.');
?>
  <h1>Projects</h1>
  <p class="lede">Each card is a comic or a shelf. The links are where to read it. PageSlam holds the books. Patreon is process and early pages. Radiation Effect is for vertical speculative shorts when one is published there.</p>
  <div class="board">
    <?php foreach (site_projects() as $project): ?>
      <article class="card" id="<?= e($project['slug']) ?>">
        <div class="sample" style="background: linear-gradient(160deg, <?= e($project['accent']) ?> 0%, #120e0c 78%)" role="img" aria-label="<?= e($project['title']) ?> sample">
          <span><?= e($project['status']) ?></span>
        </div>
        <div class="body">
          <h2><?= e($project['title']) ?></h2>
          <p><?= e($project['summary']) ?></p>
          <ul class="where">
            <?php foreach ($project['where'] as $link): ?>
              <li><a href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php
layout_end();
