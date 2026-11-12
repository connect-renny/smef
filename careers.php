<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('careers');
$pageTitle = $c['page_title'];
$activePage = 'careers';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ CAREERS HERO ═════════════════════════════ -->
      <section class="careers-hero">
        <div class="careers-container">
          <h1 class="careers-hero__title" data-aos="fade-up"><?= $c['hero_title'] ?></h1>
          <p class="careers-hero__tagline" data-aos="fade-up"><?= $c['hero_tagline'] ?></p>
          <?php foreach ($c['hero_text'] as $paragraph): ?>
          <p class="careers-hero__text" data-aos="fade-up"><?= $paragraph ?></p>
          <?php endforeach; ?>
          <p class="careers-hero__tagline careers-hero__tagline--end" data-aos="fade-up">
            <?= $c['hero_closing'] ?>
          </p>
        </div>
      </section>
      <!-- /careers-hero -->

      <!-- ═══════════════════════════ HOW TO APPLY ═════════════════════════════ -->
      <section class="careers-apply">
        <div class="careers-container" data-aos="fade-up">
          <h2 class="careers-apply__title"><?= $c['apply_title'] ?></h2>
          <?php foreach ($c['apply_text'] as $paragraph): ?>
          <p class="careers-apply__text"><?= $paragraph ?></p>
          <?php endforeach; ?>
          <p class="careers-apply__closing"><?= $c['apply_closing'] ?></p>
          <a
            class="careers-apply__btn"
            href="mailto:<?= $c['email'] ?>?subject=<?= rawurlencode($c['email_subject']) ?>"
            target="_blank"
            rel="noopener"
          >
            <?= $c['apply_button'] ?>
          </a>
        </div>
      </section>
      <!-- /careers-apply -->

<?php include __DIR__ . "/includes/map-band.php"; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
