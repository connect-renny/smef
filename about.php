<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('about');
$pageTitle = $c['page_title'];
$activePage = 'about';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ HERO ═════════════════════════════════════ -->
      <section class="about-hero">
        <div class="about-hero__bg">
          <!-- Looping film; the poster (its first frame) covers the frame until
               playback starts. -->
          <video
            src="<?= asset('assets/videos/hero-about.mp4') ?>"
            poster="<?= asset('assets/images/hero-about-poster.jpg') ?>"
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            aria-hidden="true"
          ></video>
        </div>

        <div class="about-hero__inner">
          <div class="about-hero__panel" aria-hidden="true"></div>
          <div class="about-hero__content">
            <h1 class="about-hero__title">
              <?= $c['hero_title'] ?>
            </h1>
            <p class="about-hero__subtitle">
              <?= $c['hero_subtitle'] ?>
            </p>
          </div>
        </div>
      </section>
      <!-- /hero -->

      <!-- ═══════════════════════ ABOUT SME DEVELOPMENT FUND ═══════════════════ -->
      <section class="about-intro" id="profile">
        <div class="container">
          <h2 class="about-intro__title" data-aos="fade-up">
            <?= $c['intro_title'] ?>
          </h2>
          <?php foreach ($c['intro_text'] as $paragraph): ?>
          <p class="about-intro__text" data-aos="fade-up">
            <?= $paragraph ?>
          </p>
          <?php endforeach; ?>
        </div>
      </section>
      <!-- /about-intro -->

      <!-- ═══════════════════════════ OUR VISION ═══════════════════════════════ -->
      <section class="about-feature" id="vision">
        <div class="container">
          <div class="about-feature__row row align-items-center">
            <div class="col-12 about-feature__col--media">
              <div class="about-feature__media reveal__pic">
                <img
                  src="<?= asset('assets/images/our-vision.jpg') ?>"
                  alt="<?= $c['vision_alt'] ?>"
                />
              </div>
            </div>
            <div class="col-12 about-feature__col--text">
              <div class="about-feature__body" data-aos="fade-up">
                <div class="about-feature__content">
                  <h2 class="about-feature__title"><?= $c['vision_title'] ?></h2>
                  <p class="about-feature__text">
                    <?= $c['vision_text'] ?>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- /our-vision -->

      <!-- ═══════════════════════════ OUR MISSION ══════════════════════════════ -->
      <section class="about-feature">
        <div class="container">
          <div
            class="about-feature__row about-feature__row--reverse row align-items-center flex-lg-row-reverse"
          >
            <div class="col-12 about-feature__col--media">
              <div class="about-feature__media reveal__pic">
                <img
                  src="<?= asset('assets/images/our-mission.jpg') ?>"
                  alt="<?= $c['mission_alt'] ?>"
                />
              </div>
            </div>
            <div class="col-12 about-feature__col--text">
              <div class="about-feature__body" data-aos="fade-up">
                <div class="about-feature__content">
                  <h2 class="about-feature__title"><?= $c['mission_title'] ?></h2>
                  <p class="about-feature__text">
                    <?= $c['mission_text'] ?>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- /our-mission -->

      <!-- ═══════════════════════════ OUR VALUES ═══════════════════════════════ -->
      <section class="about-values">
        <div class="about-values__banner">
          <img src="<?= asset('assets/images/our-values-handshake.jpg') ?>" alt="" />
          <span class="about-values__quote" aria-hidden="true">&ldquo;</span>
        </div>

        <div class="container">
          <h2 class="about-values__title" data-aos="fade-up">
            <?= $c['values_title'] ?>
          </h2>

          <div class="about-values__grid">
            <?php foreach ($c['values'] as $value): ?>
            <div class="about-values__item" data-aos="fade-up">
              <h3 class="about-values__name"><?= $value['name'] ?></h3>
              <p class="about-values__desc">
                <?= $value['desc'] ?>
              </p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <!-- /our-values -->

      <!-- ═══════════════════════════ SHARE HOLDERS ═══════════════════════════ -->
      <section class="about-shareholders" id="shareholders">
        <div class="container">
          <h2 class="about-shareholders__title" data-aos="fade-up">
            <?= $c['shareholders_title'] ?>
          </h2>

          <ul class="about-shareholders__list" data-aos="fade-up">
            <?php foreach ($c['shareholders'] as $holder): ?>
            <?php
              $logo = 'assets/images/shareholders/' . $holder['logo'];
              $size = @getimagesize(__DIR__ . '/' . $logo);
            ?>
            <li class="about-shareholders__item">
              <img
                src="<?= asset($logo) ?>"
                alt="<?= $holder['name'] ?>"
                <?php if ($size): ?>width="<?= $size[0] ?>" height="<?= $size[1] ?>"<?php endif; ?>
                loading="lazy"
              />
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
      <!-- /shareholders -->

      <!-- ═══════════════════════════ BOARD OF DIRECTORS ═══════════════════════ -->
      <section class="about-board" id="board">
        <div class="container">
          <h2 class="about-board__title" data-aos="fade-up">
            <?= $c['board_title'] ?>
          </h2>

          <div class="about-board__grid">
            <?php foreach ($c['board'] as $member): ?>
            <div class="about-board__card" data-aos="fade-up">
              <div class="about-board__photo">
                <img
                  src="<?= asset('assets/images/' . $member['image']) ?>"
                  alt="<?= strip_tags($member['name']) ?>"
                />
              </div>
              <h3 class="about-board__name"><?= $member['name'] ?></h3>
              <p class="about-board__role"><?= $member['role'] ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <!-- /board-of-directors -->

      <!-- ═══════════════════════════ MANAGEMENT TEAM ══════════════════════════ -->
      <section class="about-management" id="management">
        <div class="container">
          <h2 class="about-management__title" data-aos="fade-up">
            <?= $c['management_title'] ?>
          </h2>

          <div class="about-management__grid">
            <?php foreach ($c['management'] as $member): ?>
            <div class="about-management__card" data-aos="fade-up">
              <div class="about-management__photo">
                <img
                  src="<?= asset('assets/images/' . $member['image']) ?>"
                  alt="<?= strip_tags($member['name']) ?>"
                />
              </div>
              <h3 class="about-management__name"><?= $member['name'] ?></h3>
              <p class="about-management__role"><?= $member['role'] ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <!-- /management-team -->

<?php include __DIR__ . "/includes/contact-block.php"; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
