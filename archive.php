<?php
/**
 * News archive.
 *
 *   archive.php?year=2026            stories from one year
 *   archive.php?story=<slug>         one story in full
 *
 * Stories come from content/<lang>/archive.php, which reads their text from
 * the Media page copy. Years with no stories show an empty state rather than
 * a 404, so every year link on the Media page lands somewhere sensible.
 */
require_once __DIR__ . '/includes/lang.php';
$c = content('archive');
$activePage = 'media';

$years   = $c['archive_years'];
$stories = $c['stories'];

// Stories grouped by year, keeping the order they are listed in.
$byYear = [];
foreach ($stories as $s) {
  $byYear[$s['year']][] = $s;
}
// The newest year that has something in it — the default view.
$latestYear = $years[0];
foreach ($years as $y) {
  if (!empty($byYear[$y])) { $latestYear = $y; break; }
}

/** Title on one line (the copy carries <br> for the large Media layout). */
function archiveTitle(string $title): string
{
  return trim(preg_replace('/\s*<br[^>]*>\s*/i', ' ', $title));
}

/** Plain-text teaser from a story's first paragraph. */
function archiveExcerpt(array $text, int $limit = 170): string
{
  $plain = html_entity_decode(strip_tags($text[0] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
  $plain = trim(preg_replace('/\s+/u', ' ', $plain));
  if (mb_strlen($plain) > $limit) {
    $plain = rtrim(mb_substr($plain, 0, $limit));
    $plain = preg_replace('/\s+\S*$/u', '', $plain) . '…';
  }
  return htmlspecialchars($plain, ENT_QUOTES, 'UTF-8');
}

function archiveCount(array $c, int $n): string
{
  return sprintf($n === 1 ? $c['count_one'] : $c['count_many'], $n);
}

// ─── Which view ──────────────────────────────────────────────────────────────
$story = null;
if (isset($_GET['story'])) {
  foreach ($stories as $s) {
    if ($s['slug'] === $_GET['story']) { $story = $s; break; }
  }
  if (!$story) {
    http_response_code(404);
  }
}

$year = $story['year'] ?? $latestYear;
if (!$story && isset($_GET['year']) && in_array($_GET['year'], $years, true)) {
  $year = $_GET['year'];
}
$yearStories = $byYear[$year] ?? [];
$yearTitle   = sprintf($c['year_heading'], $year);

$pageTitle = $story
  ? strip_tags(archiveTitle($story['title'])) . ' — ' . $c['page_title']
  : $yearTitle . ' — ' . $c['page_title'];

include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ ARCHIVE HERO ═════════════════════════════ -->
      <section class="archive-hero<?= $story ? ' archive-hero--story' : '' ?>">
        <div class="media-container">
          <nav class="archive-crumbs" aria-label="<?= $c['crumb_label'] ?>">
            <a href="<?= url('media.php') ?>"><?= $c['crumb_media'] ?></a>
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
            <?php if ($story): ?>
            <a href="<?= url('archive.php?year=' . $year) ?>"><?= $yearTitle ?></a>
            <?php else: ?>
            <span aria-current="page"><?= $yearTitle ?></span>
            <?php endif; ?>
          </nav>

          <?php if ($story): ?>
          <h1 class="archive-hero__title archive-hero__title--story" data-aos="fade-up">
            <?= archiveTitle($story['title']) ?>
          </h1>
          <p class="archive-hero__meta" data-aos="fade-up" data-aos-delay="100">
            <span class="archive-tag"><?= $story['year'] ?></span>
            <?php if ($story['source']): ?><span><?= $story['source'] ?></span><?php endif; ?>
          </p>
          <?php else: ?>
          <h1 class="archive-hero__title" data-aos="fade-up"><?= $yearTitle ?></h1>
          <p class="archive-hero__text" data-aos="fade-up" data-aos-delay="100"<?= enAttr($c['intro']) ?>><?= $c['intro'] ?></p>
          <?php endif; ?>
        </div>
      </section>
      <!-- /archive-hero -->

      <!-- Year switcher — every year from the Media page, current one marked -->
      <div class="archive-years">
        <div class="media-container">
          <nav class="archive-years__list" aria-label="<?= $c['years_label'] ?>">
            <?php foreach ($years as $y): ?>
            <a
              href="<?= url('archive.php?year=' . $y) ?>"
              class="archive-years__item<?= $y === $year ? ' is-active' : '' ?><?= empty($byYear[$y]) ? ' is-empty' : '' ?>"
              <?= $y === $year ? 'aria-current="page"' : '' ?>
            >
              <?= $y ?>
              <?php if (!empty($byYear[$y])): ?><span class="archive-years__count"><?= count($byYear[$y]) ?></span><?php endif; ?>
            </a>
            <?php endforeach; ?>
          </nav>
        </div>
      </div>

<?php if ($story): ?>
      <!-- ═══════════════════════════ STORY ════════════════════════════════════ -->
      <article class="archive-story">
        <div class="media-container">
          <figure class="archive-story__lead" data-aos="fade-up">
            <img src="<?= asset($story['image']) ?>" alt="<?= $story['alt'] ?>" />
          </figure>

          <?php if (!empty($story['gallery'])): ?>
          <ul class="archive-story__gallery archive-story__gallery--<?= count($story['gallery']) ?>" aria-label="<?= $c['photos_label'] ?>">
            <?php foreach ($story['gallery'] as $photo): ?>
            <li>
              <img src="<?= asset($photo['image']) ?>" alt="<?= $photo['alt'] ?>" loading="lazy" />
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>

          <div class="archive-story__body">
            <?php foreach ($story['text'] as $paragraph): ?>
            <p<?= enAttr($paragraph) ?>><?= $paragraph ?></p>
            <?php endforeach; ?>
          </div>

          <a class="archive-back" href="<?= url('archive.php?year=' . $year) ?>">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <?= sprintf($c['back_to_year'], $year) ?>
          </a>
        </div>
      </article>

      <?php
      $more = array_values(array_filter($stories, fn ($s) => $s['slug'] !== $story['slug']));
      if ($more):
      ?>
      <section class="archive-list archive-list--more" aria-labelledby="archive-more-title">
        <div class="media-container">
          <h2 class="archive-list__title" id="archive-more-title"><?= $c['more_title'] ?></h2>
          <div class="archive-grid">
            <?php foreach (array_slice($more, 0, 3) as $item) include __DIR__ . '/includes/archive-card.php'; ?>
          </div>
        </div>
      </section>
      <?php endif; ?>

<?php elseif ($yearStories): ?>
      <!-- ═══════════════════════════ YEAR LIST ════════════════════════════════ -->
      <section class="archive-list">
        <div class="media-container">
          <p class="archive-list__count"<?= enAttr($c['count_many']) ?>><?= archiveCount($c, count($yearStories)) ?></p>
          <div class="archive-grid">
            <?php foreach ($yearStories as $item) include __DIR__ . '/includes/archive-card.php'; ?>
          </div>
        </div>
      </section>

<?php else: ?>
      <!-- ═══════════════════════════ EMPTY YEAR ═══════════════════════════════ -->
      <section class="archive-list">
        <div class="media-container">
          <div class="archive-empty" data-aos="fade-up">
            <span class="archive-empty__icon"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
            <h2 class="archive-empty__title"<?= enAttr($c['empty_title']) ?>><?= sprintf($c['empty_title'], $year) ?></h2>
            <p class="archive-empty__text"<?= enAttr($c['empty_text']) ?>><?= $c['empty_text'] ?></p>
            <a class="archive-empty__btn" href="<?= url('archive.php?year=' . $latestYear) ?>">
              <?= sprintf($c['empty_button'], $latestYear) ?>
            </a>
          </div>
        </div>
      </section>
<?php endif; ?>

<?php include __DIR__ . "/includes/contact-block.php"; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
