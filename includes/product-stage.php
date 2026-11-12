<?php
/**
 * One product row. Expects $stage from content/<lang>/products.php.
 *
 * A row without 'full' is copy only — no "Learn More", no modal — which is how
 * the Non-Funded Facilities row renders.
 */
?>
          <article
            id="<?= $stage['id'] ?>"
            class="products-stage <?= $stage['modifiers'] ?>"
            data-aos="fade-up"
            <?php if (isset($stage['modal_img'])): ?>
            data-modal-img="<?= asset('assets/images/' . $stage['modal_img']) ?>"
            <?php endif; ?>
            <?php if (isset($stage['modal_accent'])): ?>
            data-modal-accent="<?= $stage['modal_accent'] ?>"
            <?php endif; ?>
            <?php if (isset($stage['modal_logo'])): ?>
            data-modal-logo="<?= asset('assets/images/' . $stage['modal_logo']) ?>"
            <?php endif; ?>
            <?php if (isset($stage['modal_title'])): ?>
            data-modal-title="<?= htmlspecialchars($stage['modal_title'], ENT_QUOTES, 'UTF-8') ?>"
            <?php endif; ?>
          >
            <div class="products-stage__media">
              <div class="reveal__pic products-stage__pic">
                <img
                  src="<?= asset('assets/images/' . $stage['image']) ?>"
                  alt="<?= $stage['alt'] ?>"
                />
              </div>
            </div>
            <div class="products-stage__body">
              <?php if (isset($stage['logo'])): ?>
              <img
                class="products-stage__logo"
                src="<?= asset('assets/images/' . $stage['logo']) ?>"
                alt="<?= $stage['logo_alt'] ?>"
              />
              <?php endif; ?>
              <h3 class="products-stage__title"><?= $stage['title'] ?></h3>
              <p class="products-stage__text">
                <?= $stage['text'] ?>
              </p>
              <?php if (isset($stage['full'])): ?>
              <a href="#" class="products-stage__btn">
                <?= t('common.learn_more') ?> <i class="bi bi-arrow-right-circle"></i>
              </a>
              <div class="product-modal-full" hidden>
                <p>
                  <?= $stage['full'] ?>
                </p>
              </div>
              <?php endif; ?>
            </div>
          </article>
