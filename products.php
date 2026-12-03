<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('products');
$pageTitle = $c['page_title'];
$activePage = 'products';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ HERO ═════════════════════════════════════ -->
      <section class="products-hero">
        <div class="products-hero__bg">
          <!-- Poster shows instantly and covers the gap until the video plays -->
          <video
            class="products-hero__video"
            src="<?= asset('assets/videos/hero-products.mp4') ?>"
            poster="<?= asset('assets/images/hero-products-poster.jpg') ?>"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            aria-hidden="true"
          ></video>
        </div>

        <div class="products-hero__inner">
          <div class="products-hero__panel" aria-hidden="true"></div>
          <div class="products-hero__content">
            <h1 class="products-hero__title">
              <?= $c['hero_title'] ?>
            </h1>
          </div>
        </div>
      </section>
      <!-- /hero -->

      <!-- ═══════════════════════ SME DEVELOPMENT FUND PRODUCTS ════════════════ -->
      <section class="products-intro">
        <div class="container">
          <h2 class="products-intro__title" data-aos="fade-up">
            <?= $c['intro_title'] ?>
          </h2>
          <?php foreach ($c['intro_text'] as $i => $paragraph): ?>
          <p
            class="products-intro__text"
            data-aos="fade-up"
            data-aos-delay="<?= 150 + $i * 50 ?>"
          >
            <?= $paragraph ?>
          </p>
          <?php endforeach; ?>
        </div>
      </section>
      <!-- /products-intro -->

      <!-- ═══════════════════════════ COMMERCIAL FINANCE ═══════════════════════ -->
      <section class="products-category" aria-labelledby="<?= $c['commercial']['id'] ?>">
        <div class="products-category__band">
          <h2 class="products-category__title" id="<?= $c['commercial']['id'] ?>">
            <?= $c['commercial']['title'] ?>
          </h2>
        </div>

        <div class="products-stages">
          <?php foreach ($c['commercial']['stages'] as $stage): ?>
          <?php include __DIR__ . '/includes/product-stage.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <!-- /products-category -->

      <!-- ═══════════════════ NON-FUNDED FACILITY TYPES (slider) ════════════════ -->
      <section class="products-guarantees" data-modal-category="<?= $c['guarantees']['category'] ?>">
        <div class="products-guarantees__inner">
          <div class="swiper guarantees-swiper">
            <div class="swiper-wrapper">
              <?php foreach ($c['guarantees']['cards'] as $card): ?>
              <div class="swiper-slide">
                <article
                  class="guarantee-card"
                  data-modal-img="<?= asset('assets/images/' . $card['modal_img']) ?>"
                  data-modal-accent="<?= $card['modal_accent'] ?>"
                  <?php if (isset($card['modal_title'])): ?>
                  data-modal-title="<?= htmlspecialchars($card['modal_title'], ENT_QUOTES, 'UTF-8') ?>"
                  <?php endif; ?>
                >
                  <div class="guarantee-card__media">
                    <img
                      src="<?= asset('assets/images/' . $card['image']) ?>"
                      alt="<?= $card['alt'] ?>"
                    />
                  </div>
                  <div class="guarantee-card__body">
                    <h3 class="guarantee-card__title">
                      <?= $card['title'] ?>
                    </h3>
                    <p class="guarantee-card__text">
                      <?= $card['text'] ?>
                    </p>
                    <a href="#" class="guarantee-card__btn">
                      <?= t('common.learn_more') ?> <i class="bi bi-arrow-right-circle"></i>
                    </a>
                    <div class="product-modal-full" hidden>
                      <p>
                        <?= $card['full'] ?>
                      </p>
                    </div>
                  </div>
                </article>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>
      <!-- /products-guarantees -->

      <!-- ═══════════════════════════ RETAIL FINANCE ════════════════════════════ -->
      <section class="products-category" aria-labelledby="<?= $c['retail']['id'] ?>">
        <div class="products-category__band">
          <h2 class="products-category__title" id="<?= $c['retail']['id'] ?>">
            <?= $c['retail']['title'] ?>
          </h2>
        </div>

        <div class="products-stages">
          <?php foreach ($c['retail']['stages'] as $stage): ?>
          <?php include __DIR__ . '/includes/product-stage.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <!-- /products-category -->

      <!-- ═══════════════════ ELIGIBILITY & APPLICATION PROCESS ════════════════ -->
      <section class="products-apply">
        <div class="container">
          <div class="products-apply__body">
            <?php foreach ($c['apply'] as $i => $block): ?>
            <?php if ($i > 0): ?>
            <hr class="products-apply__divider" />
            <?php endif; ?>
            <div class="products-apply__block" data-aos="fade-up">
              <h2 class="products-apply__title"><?= $block['title'] ?></h2>
              <?php foreach ($block['lead'] as $paragraph): ?>
              <p class="products-apply__text"><?= $paragraph ?></p>
              <?php endforeach; ?>
              <ul class="products-apply__list">
                <?php foreach ($block['list'] as $item): ?>
                <li>
                  <?= $item ?>
                </li>
                <?php endforeach; ?>
              </ul>
              <?php foreach ($block['tail'] as $paragraph): ?>
              <p class="products-apply__text"><?= $paragraph ?></p>
              <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
          </div>

          <!-- Apply badge, centred under the process (design) -->
          <a href="<?= t('contact.apply_url') ?>" target="_blank" rel="noopener" class="products-apply__cta" data-aos="fade-up">
            <img
              src="<?= asset('assets/images/apply-badge-large.png') ?>"
              alt="<?= t('footer.apply_alt') ?>"
              width="579"
              height="130"
            />
          </a>
        </div>
      </section>
      <!-- /products-apply -->

<?php include __DIR__ . "/includes/contact-block.php"; ?>
    </main>

    <!-- ═══════════════════════════ PRODUCT MODAL ════════════════════════════ -->
    <div
      class="product-modal"
      id="productModal"
      role="dialog"
      aria-modal="true"
      aria-labelledby="productModalTitle"
      aria-hidden="true"
      data-lenis-prevent
      data-modal-crumb-root="<?= $c['modal']['crumb_root'] ?>"
    >
      <div class="product-modal__backdrop" data-modal-close></div>

      <div class="product-modal__dialog" role="document">
        <button
          class="product-modal__close"
          type="button"
          data-modal-close
          aria-label="<?= t('common.close') ?>"
        >
          <span class="product-modal__close-icon"
            ><i class="bi bi-x-lg"></i
          ></span>
          <span class="product-modal__close-label"><?= t('common.close') ?></span>
        </button>

        <!-- Everything below the close button scrolls, so the photo can run at
             full size while the dialog still fits the screen -->
        <div class="product-modal__scroll">
          <!-- Full-bleed product photo with the Inma mark over the top-right -->
          <div class="product-modal__media">
            <img
              class="product-modal__img"
              src="<?= asset('assets/images/modal-lease-finance.jpg') ?>"
              alt=""
            />
            <img
              class="product-modal__logo"
              src="<?= asset('assets/images/modal-product-logo.png') ?>"
              alt="<?= $c['modal']['logo_alt'] ?>"
            />
          </div>

          <!-- Colour panel with the title + the copy beside it -->
          <div class="product-modal__content">
            <div class="product-modal__aside">
              <h2 class="product-modal__title" id="productModalTitle"></h2>
            </div>

            <div class="product-modal__main">
              <!-- Breadcrumb, plus the product's own brand mark (Masar,
                   Mazaya) on the far side when it has one -->
              <div class="product-modal__head">
                <p class="product-modal__breadcrumb"></p>
                <img class="product-modal__brand" src="" alt="" hidden />
              </div>
              <div class="product-modal__body"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /product-modal -->

<?php include __DIR__ . "/includes/footer.php"; ?>
