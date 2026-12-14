<?php

declare(strict_types=1);

function layout_start(string $title, string $description): void
{
    $page = $title === 'ProFesOne' ? 'ProFesOne' : $title . ' — ProFesOne';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <link rel="stylesheet" href="assets/site.css">
</head>
<body>
  <a class="skip" href="#content">Skip to content</a>
  <header class="site-header">
    <a class="mark" href="index.php">ProFesOne</a>
    <nav>
      <a href="projects.php">Projects</a>
      <a href="appearances.php">Appearances</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
    </nav>
  </header>
  <main id="content">
    <?php
}

function layout_end(): void
{
    ?>
  </main>
  <footer class="site-footer">
    <p>500 Lines Media. Read on <a href="https://pageslam.com">PageSlam</a> and <a href="https://www.radiationeffect.com">Radiation Effect</a>. Support the work on <a href="https://www.patreon.com/profesone">Patreon</a>.</p>
  </footer>
</body>
</html>
    <?php
}
