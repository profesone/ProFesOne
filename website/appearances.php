<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

layout_start('Appearances', 'Upcoming ProFesOne appearances, with links to add each date to Google, Outlook, or Apple Calendar.');
$now = new DateTimeImmutable('now', new DateTimeZone('America/Chicago'));
$upcoming = [];
foreach (site_appearances() as $event) {
    [, $end] = event_bounds($event);
    if ($end >= $now) {
        $upcoming[] = $event;
    }
}
?>
  <h1>Appearances</h1>
  <p class="lede">Tables, fests, and signings. Add a date to your own calendar. Nothing here is a ticket link unless the note says so.</p>
  <?php if ($upcoming === []): ?>
    <p class="note">No dates on the board yet. When one is confirmed it will show up here with Google, Outlook, and Apple Calendar links.</p>
  <?php endif; ?>
  <?php foreach ($upcoming as $event): ?>
    <?php [$start, $end] = event_bounds($event); ?>
    <article class="event" id="<?= e($event['id']) ?>">
      <h2><?= e($event['title']) ?></h2>
      <p>
        <time datetime="<?= e($start->format(DATE_ATOM)) ?>"><?= e($start->format('l, F j, Y g:i a')) ?></time>
        – <?= e($end->format('g:i a T')) ?><br>
        <?= e($event['location']) ?>
      </p>
      <p><?= e($event['details']) ?></p>
      <div class="cal">
        <a href="<?= e(google_calendar_url($event)) ?>">Google Calendar</a>
        <a href="<?= e(outlook_calendar_url($event)) ?>">Outlook</a>
        <a href="<?= e(apple_calendar_url($event)) ?>">Apple Calendar</a>
      </div>
    </article>
  <?php endforeach; ?>
<?php
layout_end();
