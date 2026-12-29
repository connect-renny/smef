<?php
// Shared "Contact Us" section — appears verbatim at the foot of the home,
// about and services pages. Address lines come from lang/<lang>.php so the
// office details are written once for the whole site.
?>
      <!-- CONTACT US -->
      <section class="contact-design">
        <div class="contact-design__inner">
          <h2 class="contact-design__title"><?= t('address.title') ?></h2>

          <div class="contact-design__row">
            <div class="contact-design__brand" aria-hidden="true">
              <img src="<?= asset('assets/images/smef-logo.png') ?>" alt="" />
            </div>

            <div class="contact-design__details">
              <address class="contact-design__address">
                <strong><?= t('address.head_office') ?></strong>
                <?= t('address.org') ?><br />
                <?= t('address.pobox') ?><br />
                <?= t('address.country') ?><br />
                <?= t('address.floor') ?><br />
                <?= t('address.mall') ?><?= isRtl() ? '،' : ',' ?> <?= t('address.district') ?><br />
                <?= t('address.tel_label') ?>: <span dir="ltr"><?= t('contact.phone') ?></span><br />
                <?= t('address.email_label') ?>: <span dir="ltr"><?= t('contact.email') ?></span>
              </address>

              <?php foreach (tv('address.branches') as $branch): ?>
              <address class="contact-design__address contact-design__address--branch">
                <strong><a class="branch-map-link" href="<?= $branch['map'] ?>" target="_blank" rel="noopener" title="<?= t('address.map_open') ?>"><?= $branch['name'] ?><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></a></strong>
                <?= $branch['person'] ?><br />
                <?= $branch['numbers'] ?>
              </address>
              <?php endforeach; ?>
            </div>

            <div
              class="contact-design__map"
              aria-label="<?= t('address.map_label') ?>"
            >
              <iframe
                title="<?= t('address.map_title') ?>"
                src="https://www.google.com/maps?q=Panorama%20Mall%20Al%20Ghubrah%20Muscat%20Oman&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
            </div>
          </div>
        </div>
      </section>
      <!-- /contact-design -->
