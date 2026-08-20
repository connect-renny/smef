<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('services');
$pageTitle = $c['page_title'];
$activePage = 'services';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ HERO ═════════════════════════════════════ -->
      <section class="services-hero">
        <div class="services-hero__bg">
          <img src="<?= asset('assets/images/hero-services.jpg') ?>" alt="" />
        </div>

        <div class="services-hero__inner">
          <div class="services-hero__panel" aria-hidden="true"></div>
          <div class="services-hero__content">
            <h1 class="services-hero__title">
              <?= $c['hero_title'] ?>
            </h1>
          </div>
        </div>
      </section>
      <!-- /hero -->

      <!-- ═══════════════════════ SME DEVELOPMENT FUND SERVICES ════════════════ -->
      <section class="services-list">
        <div class="container">
          <h2 class="services-list__title" data-aos="fade-up">
            <?= $c['list_title'] ?>
          </h2>
          <p
            class="services-list__intro"
            data-aos="fade-up"
            data-aos-delay="150"
          >
            <?= $c['list_intro'] ?>
          </p>

          <div class="services-grid">
            <?php foreach ($c['cards'] as $card): ?>
            <article class="services-card" data-aos="fade-up">
              <div class="services-card__media reveal__pic">
                <img
                  src="<?= asset('assets/images/' . $card['image']) ?>"
                  alt="<?= $card['alt'] ?>"
                />
              </div>
              <div class="services-card__body">
                <h3 class="services-card__title"><?= $card['title'] ?></h3>
                <p class="services-card__text">
                  <?= $card['text'] ?>
                </p>
                <a href="#" class="services-card__btn">
                  <?= t('common.learn_more') ?> <i class="bi bi-arrow-right-circle"></i>
                </a>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <!-- /services-list -->

      <!-- ═══════════════════ HOW SMEF CAN SUPPORT YOU ═════════════════════════ -->
      <section class="services-support">
        <div class="services-support__banner">
          <img
            src="<?= asset('assets/images/featured-services.jpg') ?>"
            alt="<?= $c['support_alt'] ?>"
          />
        </div>

        <div class="container">
          <div class="services-support__body" data-aos="fade-up">
            <h2 class="services-support__title">
              <?= $c['support_title'] ?>
            </h2>
            <p class="services-support__text">
              <?= $c['support_text'] ?>
            </p>
            <a href="#" class="services-support__cta">
              <?= $c['support_cta'] ?>
            </a>
          </div>
        </div>
      </section>
      <!-- /services-support -->

<?php include __DIR__ . "/includes/contact-block.php"; ?>
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
