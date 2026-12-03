<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('testimonials');
$pageTitle = $c['page_title'];
$activePage = 'testimonials';

// The client asked for a "Page under construction" screen until the real
// stories are ready. Set this to false to bring back the full page below.
$underConstruction = true;
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
<?php if ($underConstruction): ?>
      <!-- ═══════════════════════════ UNDER CONSTRUCTION ═══════════════════════ -->
      <section class="testi-soon">
        <div class="container">
          <p class="testi-soon__eyebrow" data-aos="fade-up"><?= $c['soon']['eyebrow'] ?></p>
          <h1 class="testi-soon__title" data-aos="fade-up" data-aos-delay="100">
            <?= $c['soon']['title'] ?>
          </h1>
          <p class="testi-soon__notice" data-aos="fade-up" data-aos-delay="150">
            <?= $c['soon']['notice'] ?>
          </p>
          <p class="testi-soon__text" data-aos="fade-up" data-aos-delay="200">
            <?= $c['soon']['text'] ?>
          </p>
        </div>
      </section>
      <!-- /testi-soon -->

<?php include __DIR__ . "/includes/map-band.php"; ?>
<?php else: ?>
      <!-- ═══════════════════════════ HERO ═════════════════════════════════════ -->
      <section class="testimonials-hero">
        <div class="testimonials-hero__bg">
          <img src="<?= asset('assets/images/hero-testimonials-us.jpg') ?>" alt="" />
        </div>

        <div class="testimonials-hero__inner">
          <div class="testimonials-hero__panel" aria-hidden="true"></div>
          <div class="testimonials-hero__content">
            <h1 class="testimonials-hero__title">
              <?= $c['hero_title'] ?>
            </h1>
          </div>
        </div>
      </section>
      <!-- /hero -->

      <!-- ═══════════════════════════ TESTIMONIALS ═════════════════════════════ -->
      <section class="testi">
        <div class="container">
          <h2 class="testi__title" data-aos="fade-up">
            <?= $c['testi_title'] ?>
          </h2>
          <p class="testi__intro" data-aos="fade-up" data-aos-delay="150">
            <?= $c['testi_intro'] ?>
          </p>
        </div>

        <!-- Profile thumbnails — clicking one shows its testimonial -->
        <div class="swiper testi-thumbs">
          <div class="swiper-wrapper">
            <?php foreach ($c['thumb_images'] as $thumb): ?>
            <div class="swiper-slide">
              <div class="testi-card">
                <div class="testi-card__media">
                  <img src="<?= asset('assets/images/' . $thumb) ?>" alt="<?= $c['client_name'] ?>" />
                </div>
                <div class="testi-card__body">
                  <h3 class="testi-card__name"><?= $c['client_name'] ?></h3>
                  <p class="testi-card__type"><?= $c['client_type'] ?></p>
                  <p class="testi-card__years"><?= $c['client_years'] ?></p>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Big testimonial slide (synced to the active thumb) -->
        <div class="swiper testi-main">
          <div class="swiper-wrapper">
            <?php foreach ($c['thumb_images'] as $thumb): ?>
            <div class="swiper-slide">
              <figure class="testi-quote">
                <div class="testi-quote__bg">
                  <img src="<?= asset('assets/images/' . $c['quote_image']) ?>" alt="" />
                </div>
                <figcaption class="testi-quote__body">
                  <p class="testi-quote__text">
                    <span class="testi-quote__mark"><?= $c['quote_open'] ?></span><?= $c['quote_text'] ?><span class="testi-quote__mark testi-quote__mark--close"><?= $c['quote_close'] ?></span>
                  </p>
                  <span class="testi-quote__name"><?= $c['quote_name'] ?></span>
                  <p class="testi-quote__role">
                    <?= $c['quote_role'] ?>
                  </p>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <!-- /testimonials -->

      <!-- ═══════════════════ SUPPORTED BY SMEF SINCE 2018 ═════════════════════ -->
      <section class="testi-supported">
        <div class="container">
          <div class="testi-supported__grid">
            <h2 class="testi-supported__title" data-aos="fade-up">
              <?= $c['supported_title'] ?>
            </h2>

            <?php foreach ($c['supported_cols'] as $col): ?>
            <div class="testi-supported__col" data-aos="fade-up">
              <?php foreach ($col as $paragraph): ?>
              <p>
                <?= $paragraph ?>
              </p>
              <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <!-- /testi-supported -->

      <!-- ═══════════════════════════ APPLY CTA ════════════════════════════════ -->
      <section class="testi-cta">
        <div class="container">
          <h2 class="testi-cta__title" data-aos="fade-up">
            <?= $c['cta_title'] ?>
          </h2>
          <p class="testi-cta__text" data-aos="fade-up" data-aos-delay="150">
            <?= $c['cta_text'] ?>
          </p>
          <a href="<?= t('contact.apply_url') ?>" target="_blank" rel="noopener" class="testi-cta__btn" data-aos="fade-up" data-aos-delay="200">
            <?= $c['cta_btn'] ?>
          </a>
        </div>
      </section>
      <!-- /testi-cta -->
<?php endif; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
