<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('home');
$pageTitle = $c['page_title'];
$activePage = 'home';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ HERO ═════════════════════════════════════ -->
      <section class="hero">
        <div class="hero__bg">
          <!-- Looping film; the poster (its first frame) covers the frame until
               playback starts. -->
          <video
            src="<?= asset('assets/videos/hero-home.mp4') ?>"
            poster="<?= asset('assets/images/hero-home-poster.jpg') ?>"
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            aria-hidden="true"
          ></video>
        </div>

        <div class="hero__inner">
          <div class="hero__panel" aria-hidden="true"></div>
          <div class="hero__content">
            <h1 class="hero__title">
              <?= $c['hero_title'] ?>
            </h1>
          </div>
        </div>
      </section>
      <!-- /hero -->

      <!-- ═══════════════════════════ INTRO / WELCOME ═════════════════════════ -->
      <section class="intro">
        <div class="container">
          <h2 class="intro__title" data-aos="fade-up">
            <?= $c['intro_title'] ?>
          </h2>
          <?php foreach ($c['intro_text'] as $paragraph): ?>
          <p class="intro__text" data-aos="fade-up" data-aos-delay="150">
            <?= $paragraph ?>
          </p>
          <?php endforeach; ?>
        </div>
      </section>
      <!-- /intro -->

      <!-- ═══════════════════════════ FEATURED ════════════════════════════════ -->
      <section class="featured">
        <div class="container">
          <?php foreach ($c['featured'] as $i => $feature): ?>
          <?php $reverse = ($i % 2) === 1; // rows alternate image-left / image-right ?>
          <div
            class="featured__row<?= $reverse ? ' featured__row--reverse' : '' ?> row align-items-center<?= $reverse ? ' flex-lg-row-reverse' : '' ?>"
          >
            <div class="col-12 featured__col--media">
              <div class="featured__media reveal__pic">
                <img
                  src="<?= asset('assets/images/' . $feature['image']) ?>"
                  alt="<?= $feature['alt'] ?>"
                />
              </div>
            </div>
            <div class="col-12 featured__col--text">
              <div class="featured__body" data-aos="fade-up">
                <div class="featured__content">
                  <span class="featured__label"><?= $feature['label'] ?></span>
                  <h2 class="featured__title">
                    <?= $feature['title'] ?>
                  </h2>
                  <p class="featured__text">
                    <?= $feature['text'] ?>
                  </p>
                  <a href="<?= url($feature['href']) ?>" class="btn-outline">
                    <span class="btn-outline__label"><?= $feature['cta'] ?></span>
                    <span class="btn-outline__icon">
                      <i class="bi bi-chevron-right"></i>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </section>
      <!-- /featured -->

      <!-- ═══════════════════════ FEATURED SUCCESS STORY ══════════════════════ -->
      <section class="success">
        <div class="success__bg">
          <img
            src="<?= asset('assets/images/featured-success.jpg') ?>"
            alt="<?= $c['success_alt'] ?>"
          />
        </div>
        <div class="success__inner">
          <div class="success__panel" aria-hidden="true"></div>
          <div class="success__content" data-aos="fade-up">
            <span class="success__label"><?= $c['success_label'] ?></span>
            <blockquote class="success__quote">
              <?= $c['success_quote'] ?>
            </blockquote>
          </div>
        </div>
      </section>
      <!-- /success -->

      <!-- ═══════════════════════ LATEST NEWS & UPDATES ═══════════════════════ -->
      <section class="news">
        <div class="container">
          <div class="news__head" data-aos="fade-up">
            <h2 class="news__title"><?= $c['news_title'] ?></h2>
            <p class="news__subtitle">
              <?= $c['news_subtitle'] ?>
            </p>
          </div>
        </div>

        <!-- Lead photo of the featured story, full width -->
        <div class="news__feature">
          <img
            src="<?= asset('assets/images/' . $c['news_image']) ?>"
            alt="<?= $c['news_image_alt'] ?>"
          />
        </div>

        <!-- Strip of event photos -->
        <ul class="news__gallery">
          <?php foreach ($c['news_gallery'] as $photo): ?>
          <li class="news__gallery-item">
            <img
              src="<?= asset('assets/images/' . $photo['image']) ?>"
              alt="<?= $photo['alt'] ?>"
              loading="lazy"
            />
          </li>
          <?php endforeach; ?>
        </ul>

        <!-- Featured story on a green band -->
        <div class="news__story">
          <div class="container">
            <div class="news__story-inner" data-aos="fade-up">
              <h3 class="news__story-title"><?= $c['news_story_title'] ?></h3>
              <span class="news__story-rule" aria-hidden="true"></span>
              <?php foreach ($c['news_story_text'] as $paragraph): ?>
              <p class="news__story-text"<?= enAttr($paragraph) ?>><?= $paragraph ?></p>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>
      <!-- /news -->

      <!-- ═══════════════════════ FREQUENTLY ASKED QUESTIONS ══════════════════ -->
      <section class="faq">
        <div class="container">
          <div class="faq__head" data-aos="fade-up">
            <h2 class="faq__title"><?= $c['faq_title'] ?></h2>
            <p class="faq__subtitle">
              <?= $c['faq_subtitle'] ?>
            </p>
          </div>

          <div class="accordion faq__list" id="faqAccordion" data-aos="fade-up">
            <?php foreach ($c['faq'] as $i => $item): ?>
            <?php $id = 'faqCollapse' . ($i + 1); ?>
            <div class="accordion-item faq__item">
              <h3 class="accordion-header">
                <button
                  class="accordion-button faq__q collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#<?= $id ?>"
                  aria-expanded="false"
                  aria-controls="<?= $id ?>"
                >
                  <?= $item['q'] ?>
                  <span class="faq__icon" aria-hidden="true"></span>
                </button>
              </h3>
              <div
                id="<?= $id ?>"
                class="accordion-collapse collapse"
                data-bs-parent="#faqAccordion"
              >
                <div class="accordion-body faq__a">
                  <p>
                    <?= $item['a'] ?>
                  </p>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <!-- /faq -->

<?php include __DIR__ . "/includes/contact-block.php"; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
