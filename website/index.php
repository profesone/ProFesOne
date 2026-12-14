<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

layout_start(
    'ProFesOne',
    'Comics by ProFesOne. See the projects, where to read them, and where to find the artist next.'
);
$projects = array_slice(site_projects(), 0, 4);
?>
  <p class="muted">500 Lines Media</p>
  <h1>Comics you can open, not just scroll past.</h1>
  <p class="lede">ProFesOne draws finished shorts and serials. This site is the map: what exists, where it lives, and when there is a table to stand at.</p>
  <div class="actions">
    <a class="button" href="projects.php">See the projects</a>
    <a class="button alt" href="appearances.php">Upcoming appearances</a>
  </div>
  <h2>On the board</h2>
  <div class="board">
    <?php foreach ($projects as $project): ?>
      <article class="card">
        <div class="sample" style="background: linear-gradient(145deg, <?= e($project['accent']) ?>, #1c140f 80%)">
          <span><?= e($project['status']) ?></span>
        </div>
        <div class="body">
          <h2><?= e($project['title']) ?></h2>
          <p><?= e($project['summary']) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <p><a href="projects.php">All projects</a></p>
<?php
layout_end();
