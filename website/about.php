<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

layout_start('About', 'ProFesOne is the comic work of 500 Lines Media.');
?>
  <h1>About</h1>
  <p class="lede">ProFesOne is the name on the pages. 500 Lines Media is the studio. The work is short comics and serials, posted where a reader can finish them.</p>
  <h2>Where to read</h2>
  <ul>
    <li><a href="https://pageslam.com">PageSlam</a> — the home shelf for these books, in a Webtoon-style reader.</li>
    <li><a href="https://www.radiationeffect.com">Radiation Effect</a> — speculative-fiction magazine shorts, when a story is published there.</li>
    <li><a href="https://www.patreon.com/profesone">Patreon</a> — early pages and process. Not the only copy of a finished story.</li>
  </ul>
  <p>Social posts point back here and to those shelves. If a series has its own URL, it belongs on that project card.</p>
<?php
layout_end();
