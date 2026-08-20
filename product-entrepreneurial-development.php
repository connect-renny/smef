<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('product-entrepreneurial-development');
$pageTitle = $c['page_title'];
$activePage = 'product-detail';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ BANNER ═══════════════════════════════════ -->
      <section class="product-detail-hero">
        <img
          src="<?= asset('assets/images/hero-entrepreneurial-development.jpg') ?>"
          alt="<?= $c['hero_alt'] ?>"
        />
      </section>
      <!-- /banner -->

      <!-- ═══════════════════════════ INTRO (RED) ══════════════════════════════ -->
      <section class="product-detail-intro">
        <div class="container">
          <h1 class="product-detail-intro__title" data-aos="fade-up">
            <?= $c['intro_title'] ?>
          </h1>
          <?php foreach ($c['intro_text'] as $i => $paragraph): ?>
          <p
            class="product-detail-intro__text"
            data-aos="fade-up"
            data-aos-delay="<?= 150 + $i * 50 ?>"
          >
            <?= $paragraph ?>
          </p>
          <?php endforeach; ?>
        </div>
      </section>
      <!-- /intro -->

      <!-- ═══════════════════════ FEATURE ROWS ═════════════════════════════════ -->
      <?php foreach ($c['features'] as $i => $feature): ?>
      <?php $reverse = ($i % 2) === 1; // rows alternate image-left / image-right ?>
      <section class="product-detail-feature">
        <div class="container">
          <div
            class="product-detail-feature__row<?= $reverse ? ' product-detail-feature__row--reverse' : '' ?> row<?= $reverse ? ' flex-lg-row-reverse' : '' ?>"
          >
            <div class="col-12 product-detail-feature__col--media">
              <div class="product-detail-feature__media reveal__pic">
                <img
                  src="<?= asset('assets/images/' . $feature['image']) ?>"
                  alt="<?= $feature['alt'] ?>"
                />
              </div>
            </div>
            <div class="col-12 product-detail-feature__col--text">
              <div class="product-detail-feature__body" data-aos="fade-up">
                <div class="product-detail-feature__content">
                  <h2 class="product-detail-feature__title">
                    <?= $feature['title'] ?>
                  </h2>
                  <?php foreach ($feature['text'] as $paragraph): ?>
                  <p class="product-detail-feature__text">
                    <?= $paragraph ?>
                  </p>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- /<?= $feature['image'] ?> -->
      <?php endforeach; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
