<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('initiatives');
$pageTitle = $c['page_title'];
$activePage = 'initiatives';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ HERO ═════════════════════════════════════ -->
      <section class="si-hero">
        <div class="si-hero__bg">
          <!-- Looping film; the poster (its first frame) covers the frame until
               playback starts. -->
          <video
            src="<?= asset('assets/videos/hero-initiatives.mp4') ?>"
            poster="<?= asset('assets/images/hero-initiatives-poster.jpg') ?>"
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            aria-hidden="true"
          ></video>
        </div>

        <div class="si-hero__inner">
          <div class="si-hero__panel" aria-hidden="true"></div>
          <div class="si-hero__content">
            <h1 class="si-hero__title"><?= $c['hero_title'] ?></h1>
          </div>
        </div>
      </section>
      <!-- /hero -->

      <!-- ═══════════════════════════ OMAN ACADEMY ═════════════════════════════ -->
      <section class="si-intro">
        <div class="si-container">
          <img
            class="si-intro__logo"
            src="<?= asset('assets/images/initiatives/oman-academy-logo.png') ?>"
            alt="<?= $c['logo_alt'] ?>"
            width="477"
            height="257"
            data-aos="fade-up"
          />

          <?php foreach ($c['blocks'] as $block): ?>
          <div class="si-block" data-aos="fade-up">
            <h2 class="si-title"><?= $block['title'] ?></h2>
            <?php foreach ($block['text'] as $paragraph): ?>
            <p class="si-text"><?= $paragraph ?></p>
            <?php endforeach; ?>
          </div>
          <span class="si-rule" aria-hidden="true"></span>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- ═══════════════════════════ PROGRAMS AND SERVICES ════════════════════ -->
      <section class="si-programs" aria-labelledby="si-programs-title">
        <div class="si-programs__list">
          <?php foreach ($c['programs'] as $i => $program): ?>
          <article class="si-program" data-aos="fade-up">
            <div class="si-program__media">
              <img
                src="<?= asset('assets/images/initiatives/' . $program['image']) ?>"
                alt="<?= $program['alt'] ?>"
                loading="lazy"
              />
            </div>
            <div class="si-program__body">
              <?php if ($i === 0): ?>
              <h2 class="si-programs__title" id="si-programs-title"><?= $c['programs_title'] ?></h2>
              <?php endif; ?>
              <h3 class="si-program__title"><?= $program['title'] ?></h3>
              <?php foreach ($program['text'] as $paragraph): ?>
              <p class="si-program__text"><?= $paragraph ?></p>
              <?php endforeach; ?>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- ═══════════════════════════ GROUP PHOTO ══════════════════════════════ -->
      <div class="si-photo">
        <img
          src="<?= asset('assets/images/initiatives/academy-group.jpg') ?>"
          alt="<?= $c['group_alt'] ?>"
          loading="lazy"
        />
      </div>

      <!-- ═══════════════════════════ NATIONAL IMPACT ══════════════════════════ -->
      <section class="si-impact">
        <div class="si-container">
          <div class="si-block" data-aos="fade-up">
            <h2 class="si-title"><?= $c['impact_title'] ?></h2>
            <?php foreach ($c['impact_text'] as $paragraph): ?>
            <p class="si-text"><?= $paragraph ?></p>
            <?php endforeach; ?>
          </div>

          <span class="si-rule" aria-hidden="true"></span>

          <div class="si-block" data-aos="fade-up">
            <h2 class="si-title si-title--tagline"><?= $c['closing_title'] ?></h2>
            <?php foreach ($c['closing_text'] as $paragraph): ?>
            <p class="si-text"><?= $paragraph ?></p>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

<?php include __DIR__ . "/includes/contact-block.php"; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
