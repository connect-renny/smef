<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('media');
$pageTitle = $c['page_title'];
$activePage = 'media';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ MEDIA HERO ═══════════════════════════════ -->
      <section class="media-hero">
        <div class="container">
          <?php /* E-Brochure download hidden at the client's request until the
                   PDF is ready; restore this block to bring it back.
          <div class="media-hero__top">
            <a href="#" class="media-hero__brochure">
              <span><?= $c['brochure'] ?></span>
              <img src="<?= asset('assets/images/pdf-icon.png') ?>" alt="PDF" />
            </a>
          </div>
          */ ?>

          <div class="media-hero__content">
            <h1 class="media-hero__title" data-aos="fade-up">
              <?= $c['hero_title'] ?>
            </h1>
            <p class="media-hero__text" data-aos="fade-up" data-aos-delay="150">
              <?= $c['hero_text'] ?>
            </p>
          </div>
        </div>
      </section>
      <!-- /media-hero -->

      <!-- ═══════════════════════════ LEAD STORY ═══════════════════════════════ -->
      <?php $story = $c['story']; ?>
      <section class="media-story" aria-labelledby="media-story-title">
        <!-- Lead photo and a strip of event photos (shared with the home page) -->
        <div class="news__feature">
          <img
            src="<?= asset('assets/images/' . $story['image']) ?>"
            alt="<?= $story['image_alt'] ?>"
          />
        </div>
        <ul class="news__gallery">
          <?php foreach ($story['gallery'] as $photo): ?>
          <li class="news__gallery-item">
            <img
              src="<?= asset('assets/images/' . $photo['image']) ?>"
              alt="<?= $photo['alt'] ?>"
              loading="lazy"
            />
          </li>
          <?php endforeach; ?>
        </ul>

        <div class="media-story__article">
          <div class="media-container">
            <h2 class="media-story__title" id="media-story-title" data-aos="fade-up">
              <?= $story['title'] ?>
            </h2>
            <p class="media-story__source"><?= $story['source'] ?></p>
            <div class="media-story__body">
              <?php foreach ($story['text'] as $paragraph): ?>
              <p<?= enAttr($paragraph) ?>><?= $paragraph ?></p>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>
      <!-- /media-story -->

      <!-- ═══════════════════════════ AWARD STORY ══════════════════════════════ -->
      <?php $award = $c['award']; ?>
      <section class="media-award" aria-labelledby="media-award-title">
        <div class="media-container">
          <div class="media-award__photos" data-aos="fade-up">
            <?php foreach ($award['images'] as $photo): ?>
            <div class="media-award__photo media-award__photo--<?= $photo['shape'] ?>">
              <img
                src="<?= asset('assets/images/media/' . $photo['image']) ?>"
                alt="<?= $photo['alt'] ?>"
                loading="lazy"
              />
            </div>
            <?php endforeach; ?>
          </div>

          <h2 class="media-award__title" id="media-award-title"><?= $award['title'] ?></h2>
          <?php foreach ($award['text'] as $paragraph): ?>
          <p class="media-award__text"><?= $paragraph ?></p>
          <?php endforeach; ?>
        </div>
      </section>
      <!-- /media-award -->

      <!-- ═══════════════════════════ ARCHIVES ═════════════════════════════════ -->
      <section class="media-archive">
        <div class="media-container">
          <nav class="media-archive__years" aria-label="<?= $c['archives_label'] ?>" data-aos="fade-up">
            <?php foreach ($c['archive_years'] as $year): ?>
            <a href="<?= url('archive.php?year=' . $year) ?>"><?= sprintf($c['year_heading'], $year) ?></a>
            <?php endforeach; ?>
          </nav>
        </div>
      </section>
      <!-- /media-archive -->

<?php include __DIR__ . "/includes/contact-block.php"; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
