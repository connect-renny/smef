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
          <div class="media-hero__top">
            <a href="#" class="media-hero__brochure">
              <span><?= $c['brochure'] ?></span>
              <img src="<?= asset('assets/images/pdf-icon.png') ?>" alt="PDF" />
            </a>
          </div>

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

      <!-- ═══════════════════════════ ARCHIVES ═════════════════════════════════ -->
      <section class="media-archive">
        <div class="container">
          <?php foreach ($c['archives'] as $i => $archive): ?>
          <?php if ($i > 0): ?>
          <hr class="media-archive__divider" />
          <?php endif; ?>

          <!-- ── <?= $archive['year'] ?> ── -->
          <h2 class="media-archive__year" data-aos="fade-up">
            <?= sprintf($c['year_heading'], $archive['year']) ?>
          </h2>
          <div class="media-archive__carousel" data-aos="fade-up">
            <div class="swiper media-archive__swiper">
              <div class="swiper-wrapper">
                <?php foreach ($archive['images'] as $image): ?>
                <div class="swiper-slide">
                  <article class="archive-card">
                    <div class="archive-card__media">
                      <img src="<?= asset('assets/images/' . $image) ?>" alt="" />
                    </div>
                    <p class="archive-card__date"><?= $c['card_date'] ?></p>
                    <h3 class="archive-card__name"><?= $c[$archive['name']] ?></h3>
                    <p class="archive-card__desc"><?= $c['card_desc'] ?></p>
                  </article>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
            <button class="archive-nav archive-nav--prev" aria-label="<?= t('common.previous') ?>">
              <i class="bi bi-chevron-left"></i>
            </button>
            <button class="archive-nav archive-nav--next" aria-label="<?= t('common.next') ?>">
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
          <?php endforeach; ?>

          <!-- ── Older archives (year links) ── -->
          <nav class="media-archive__more" aria-label="<?= $c['older_label'] ?>" data-aos="fade-up">
            <?php foreach ($c['older_years'] as $year): ?>
            <a href="#"><?= sprintf($c['year_heading'], $year) ?></a>
            <?php endforeach; ?>
          </nav>
        </div>
      </section>
      <!-- /media-archive -->
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
